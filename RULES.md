# RULES — ATURAN PENGEMBANGAN APLIKASI TMS PRIMALOGI

> Dokumen ini adalah **hukum tertinggi** dalam pengembangan aplikasi TMS Primalogi.
> Seluruh developer WAJIB membaca, memahami, dan mematuhi seluruh aturan di sini
> sebelum menulis satu baris kode pun.
> Kode yang melanggar aturan ini akan ditolak saat code review.

---

## DAFTAR ISI

1. [Prinsip Utama](#1-prinsip-utama)
2. [Aturan Laravel — Backend](#2-aturan-laravel--backend)
3. [Aturan Query & Database](#3-aturan-query--database)
4. [Aturan React — Frontend](#4-aturan-react--frontend)
5. [Aturan Desain & UI](#5-aturan-desain--ui)
6. [Aturan Performa & Optimasi](#6-aturan-performa--optimasi)
7. [Aturan Keamanan](#7-aturan-keamanan)
8. [Aturan Git & Kolaborasi](#8-aturan-git--kolaborasi)
9. [Checklist Sebelum Push](#9-checklist-sebelum-push)

---

## 1. PRINSIP UTAMA

### 1.1 Tiga Pilar Pengembangan

Seluruh keputusan teknis di proyek ini berpijak pada tiga pilar:

```
┌─────────────────────────────────────────────────────────┐
│                                                         │
│   READABLE        PERFORMANT        CONSISTENT          │
│                                                         │
│  Kode mudah      Query efisien     Tampilan seragam     │
│  dibaca siapa    & tidak boros     di semua halaman     │
│  saja            resource          sesuai DESIGN.md     │
│                                                         │
└─────────────────────────────────────────────────────────┘
```

### 1.2 Prinsip SOLID — Wajib Diterapkan

| Prinsip | Artinya | Contoh Penerapan |
|---|---|---|
| **S** — Single Responsibility | Satu class, satu tanggung jawab | `OrderService` hanya urus logika order |
| **O** — Open/Closed | Terbuka untuk ekstensi, tertutup untuk modifikasi | Tambah fitur lewat class baru, bukan edit class lama |
| **L** — Liskov Substitution | Subclass bisa menggantikan parent tanpa efek samping | Repository konkret bisa swap tanpa ubah Service |
| **I** — Interface Segregation | Interface kecil & spesifik, bukan satu interface raksasa | `OrderRepositoryInterface` terpisah dari `ReportRepositoryInterface` |
| **D** — Dependency Inversion | Depend pada abstraksi, bukan implementasi | Inject `OrderRepositoryInterface`, bukan `EloquentOrderRepository` |

### 1.3 Referensi Wajib

Setiap developer WAJIB membaca dan menjadikan referensi utama:

- **Laravel Best Practices**: https://github.com/alexeymezenin/laravel-best-practices
- **Design System**: `DESIGN.md` di root repository ini
- **Arsitektur Database**: `docs/ERD.md`

---

## 2. ATURAN LARAVEL — BACKEND

### 2.1 Struktur & Tanggung Jawab Layer

```
Request → Controller → Service → Repository → Model → Database
                ↓
           FormRequest (validasi)
```

**Controller** — hanya boleh:
- Menerima request
- Memanggil FormRequest untuk validasi
- Memanggil Service
- Return response (Inertia::render / redirect / response)

**Controller TIDAK BOLEH:**
- Menulis query Eloquent secara langsung
- Menulis business logic
- Menulis kalkulasi atau kondisi bisnis
- Memanggil Model secara langsung (kecuali via Service/Repository)

```php
// ❌ SALAH — logic di controller
public function store(Request $request)
{
    $order = Order::create($request->all());
    $order->status = 'confirmed';
    $order->save();
    Notification::send(...);
    return redirect()->back();
}

// ✅ BENAR — controller tipis
public function store(CreateOrderRequest $request): RedirectResponse
{
    $this->orderService->createOrder($request->validated());
    return redirect()->route('orders.index')
        ->with('success', 'Order berhasil dibuat.');
}
```

---

### 2.2 Validasi — Selalu di FormRequest

```php
// ❌ SALAH — validasi di controller
public function store(Request $request)
{
    $request->validate([
        'client_id' => 'required|exists:clients,id',
    ]);
}

// ✅ BENAR — validasi di FormRequest terpisah
class CreateOrderRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'client_id'          => ['required', 'integer', 'exists:clients,id'],
            'material_type_id'   => ['required', 'integer', 'exists:material_types,id'],
            'origin_address'     => ['required', 'string', 'max:500'],
            'destination_address'=> ['required', 'string', 'max:500'],
            'weight_kg'          => ['required', 'numeric', 'min:0.1'],
            'scheduled_at'       => ['required', 'date', 'after:now'],
        ];
    }

    public function messages(): array
    {
        return [
            'client_id.required'    => 'Klien wajib dipilih.',
            'scheduled_at.after'    => 'Jadwal harus lebih dari waktu sekarang.',
        ];
    }
}
```

---

### 2.3 Service Layer — Tempat Business Logic

```php
// ✅ BENAR — business logic di Service
class OrderService
{
    public function __construct(
        private readonly OrderRepositoryInterface $orderRepository,
        private readonly DriverRepositoryInterface $driverRepository,
    ) {}

    public function createOrder(array $data): Order
    {
        return DB::transaction(function () use ($data) {
            $order = $this->orderRepository->create([
                ...$data,
                'order_code' => $this->generateOrderCode(),
                'status'     => OrderStatus::PENDING,
                'created_by' => auth()->id(),
            ]);

            event(new OrderCreated($order));

            return $order;
        });
    }

    private function generateOrderCode(): string
    {
        return 'PML-' . now()->format('Ym') . '-' . strtoupper(Str::random(6));
    }
}
```

---

### 2.4 Repository Pattern — Selalu Lewat Interface

```php
// ✅ BENAR — interface di Contracts/
interface OrderRepositoryInterface
{
    public function getAllPaginated(array $filters, int $perPage = 25): LengthAwarePaginator;
    public function findByOrderCode(string $orderCode): ?Order;
    public function create(array $data): Order;
    public function updateStatus(int $id, OrderStatus $status): bool;
}

// ✅ BENAR — implementasi di Eloquent/
class EloquentOrderRepository implements OrderRepositoryInterface
{
    public function getAllPaginated(array $filters, int $perPage = 25): LengthAwarePaginator
    {
        return Order::query()
            ->when($filters['status'] ?? null, fn($q, $v) => $q->where('status', $v))
            ->when($filters['client_id'] ?? null, fn($q, $v) => $q->where('client_id', $v))
            ->latest()
            ->paginate($perPage);
    }
}
```

---

### 2.5 Model — Aturan Penulisan

```php
// ✅ BENAR — model yang rapi
class Order extends Model
{
    use HasFactory, SoftDeletes;

    // Selalu definisikan $fillable — JANGAN gunakan $guarded = []
    protected $fillable = [
        'order_code', 'client_id', 'material_type_id',
        'origin_address', 'destination_address',
        'origin_lat', 'origin_lng', 'destination_lat', 'destination_lng',
        'weight_kg', 'notes', 'status', 'scheduled_at',
        'delivered_at', 'created_by',
    ];

    // Selalu definisikan $casts
    protected $casts = [
        'status'       => OrderStatus::class,
        'scheduled_at' => 'datetime',
        'delivered_at' => 'datetime',
        'weight_kg'    => 'decimal:2',
        'origin_lat'   => 'decimal:8',
        'origin_lng'   => 'decimal:8',
    ];

    // Relasi — nama method deskriptif
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function activeAssignment(): HasOne
    {
        return $this->hasOne(OrderAssignment::class)->where('is_active', true);
    }

    // Scope — untuk query yang sering dipakai
    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', OrderStatus::PENDING);
    }

    public function scopeByStatus(Builder $query, OrderStatus $status): Builder
    {
        return $query->where('status', $status);
    }
}
```

---

### 2.6 Penamaan — Konvensi Wajib

| Apa | Format | Contoh |
|---|---|---|
| Controller | Singular + Controller | `OrderController` |
| Model | Singular | `Order`, `Driver` |
| Tabel database | Plural, snake_case | `order_assignments` |
| Service | Singular + Service | `OrderService` |
| Repository Interface | Singular + RepositoryInterface | `OrderRepositoryInterface` |
| Repository Implementasi | Eloquent + Singular + Repository | `EloquentOrderRepository` |
| FormRequest | Verb + Model + Request | `CreateOrderRequest`, `UpdateOrderRequest` |
| Event | PastTense noun | `OrderCreated`, `OrderAssigned` |
| Listener | Verb + Noun | `SendOrderCreatedNotification` |
| Job | Verb + Noun | `ProcessOrderNotification` |
| Enum | Singular | `OrderStatus`, `VehicleType` |
| Method | camelCase, deskriptif | `getActiveDrivers()`, `calculateDeliveryTime()` |
| Variable | camelCase | `$orderCode`, `$driverList` |
| Config key | snake_case | `primalogi.order_code_prefix` |

---

### 2.7 Hal-Hal yang DILARANG di Laravel

```php
// ❌ DILARANG — akses env() langsung di kode
$prefix = env('ORDER_PREFIX');
// ✅ Gunakan config()
$prefix = config('primalogi.order_code_prefix');

// ❌ DILARANG — instantiasi class langsung
$service = new OrderService();
// ✅ Gunakan Dependency Injection
public function __construct(private readonly OrderService $orderService) {}

// ❌ DILARANG — string status hardcode
if ($order->status === 'on_delivery') { ... }
// ✅ Gunakan Enum
if ($order->status === OrderStatus::ON_DELIVERY) { ... }

// ❌ DILARANG — DocBlock tidak perlu jika nama sudah jelas
/** Get all orders */
public function getAllOrders() { ... }
// ✅ Cukup nama method yang deskriptif + type hint
public function getAllPaginatedOrders(array $filters): LengthAwarePaginator { ... }

// ❌ DILARANG — logika di route file
Route::get('/orders', function () {
    return Order::where('status', 'pending')->get();
});
// ✅ Arahkan ke Controller
Route::get('/orders', [OrderController::class, 'index']);
```

---

## 3. ATURAN QUERY & DATABASE

> Ini adalah aturan yang paling kritis untuk performa aplikasi.
> **Aturan utama: SELECT hanya kolom yang benar-benar dibutuhkan.**

### 3.1 Prinsip Select Minimal

```php
// ❌ SALAH — mengambil semua kolom padahal hanya butuh 3
$orders = Order::all();

// ✅ BENAR — ambil hanya kolom yang ditampilkan di UI
$orders = Order::select('id', 'order_code', 'status', 'scheduled_at')
    ->paginate(25);
```

**Panduan kolom per use case:**

| Kebutuhan UI | Kolom yang di-SELECT |
|---|---|
| Tabel daftar order | `id`, `order_code`, `status`, `scheduled_at`, `client_id` |
| Badge status order | `id`, `status` |
| Tracking publik (posisi barang) | `order_code`, `status`, `scheduled_at`, `delivered_at` |
| Tracking log timeline | `status`, `notes`, `created_at` |
| Dropdown pilih driver | `id`, `user_id` (lalu eager load `user:id,name`) |
| KPI dashboard | Gunakan `selectRaw` dengan aggregate function |
| Nama klien di tabel | `id`, `company_name` — via eager load |

```php
// ✅ BENAR — tracking publik: hanya ambil yang perlu ditampilkan ke klien
public function getPublicTrackingInfo(string $orderCode): ?array
{
    $order = Order::select('id', 'order_code', 'status', 'scheduled_at', 'delivered_at')
        ->where('order_code', $orderCode)
        ->first();

    if (! $order) return null;

    $logs = TrackingLog::select('status', 'notes', 'created_at')
        ->where('order_id', $order->id)
        ->orderBy('created_at', 'asc')
        ->get();

    return [
        'order_code'   => $order->order_code,
        'status'       => $order->status,
        'status_label' => $order->status->label(),
        'scheduled_at' => $order->scheduled_at,
        'delivered_at' => $order->delivered_at,
        'timeline'     => $logs,
    ];
}
```

---

### 3.2 Eager Loading — Wajib, Tidak Boleh N+1

```php
// ❌ SALAH — N+1 query (1 query untuk orders + N query untuk setiap client)
$orders = Order::all();
foreach ($orders as $order) {
    echo $order->client->company_name; // query baru setiap iterasi
}

// ✅ BENAR — eager loading, 2 query total
$orders = Order::with('client:id,company_name')->paginate(25);

// ✅ BENAR — eager loading dengan select spesifik pada relasi
$orders = Order::select('id', 'order_code', 'status', 'client_id', 'scheduled_at')
    ->with([
        'client:id,company_name',
        'activeAssignment:id,order_id,driver_id,vehicle_id',
        'activeAssignment.driver:id,user_id',
        'activeAssignment.driver.user:id,name',
    ])
    ->paginate(25);
```

**Aturan eager loading:**
- Selalu gunakan `with()` jika relasi akan diakses di view/resource
- Selalu tentukan kolom spesifik di eager load: `with('client:id,company_name')`
- Gunakan `withCount()` jika hanya butuh jumlah relasi
- Gunakan `has()` / `whereHas()` untuk filter berdasarkan relasi — jangan load relasi dulu baru filter di PHP

```php
// ❌ SALAH — load semua lalu filter di PHP
$orders = Order::with('trackingLogs')->get()
    ->filter(fn($o) => $o->trackingLogs->isNotEmpty());

// ✅ BENAR — filter di database
$orders = Order::has('trackingLogs')->get();
```

---

### 3.3 Chunk untuk Data Besar

```php
// ❌ SALAH — load ribuan record ke memory sekaligus
$orders = Order::whereMonth('created_at', now()->month)->get();
foreach ($orders as $order) {
    // proses...
}

// ✅ BENAR — proses per batch 200 record
Order::whereMonth('created_at', now()->month)
    ->select('id', 'order_code', 'status', 'client_id')
    ->chunk(200, function ($orders) {
        foreach ($orders as $order) {
            // proses...
        }
    });
```

---

### 3.4 Cache — Untuk Data yang Jarang Berubah

```php
// ✅ BENAR — cache data KPI selama 5 menit
public function getKpiSummary(): array
{
    return Cache::remember('kpi:summary:' . now()->format('Ymd-Hi'), 300, function () {
        return [
            'total_orders'    => Order::count(),
            'pending'         => Order::pending()->count(),
            'on_delivery'     => Order::byStatus(OrderStatus::ON_DELIVERY)->count(),
            'delivered_today' => Order::byStatus(OrderStatus::DELIVERED)
                ->whereDate('delivered_at', today())
                ->count(),
        ];
    });
}

// ✅ BENAR — invalidate cache saat data berubah
public function updateOrderStatus(int $orderId, OrderStatus $status): bool
{
    $result = $this->orderRepository->updateStatus($orderId, $status);
    Cache::forget('kpi:summary:' . now()->format('Ymd-Hi'));
    return $result;
}
```

**Data yang WAJIB di-cache:**
- Data KPI dashboard (TTL: 5 menit)
- Daftar material types, carriers (TTL: 1 jam — jarang berubah)
- Permission per user (TTL: sampai user logout — Spatie sudah handle ini)

**Data yang TIDAK BOLEH di-cache:**
- Status order real-time
- Tracking logs terbaru
- Data yang berubah setiap request

---

### 3.5 Aggregate & Raw Query untuk Laporan

```php
// ✅ BENAR — gunakan aggregate di database, bukan di PHP
public function getOnTimeDeliveryRate(Carbon $start, Carbon $end): float
{
    $total = Order::whereBetween('delivered_at', [$start, $end])
        ->byStatus(OrderStatus::DELIVERED)
        ->count();

    if ($total === 0) return 0;

    $onTime = Order::whereBetween('delivered_at', [$start, $end])
        ->byStatus(OrderStatus::DELIVERED)
        ->whereColumn('delivered_at', '<=', 'scheduled_at')
        ->count();

    return round(($onTime / $total) * 100, 2);
}

// ✅ BENAR — selectRaw untuk chart data
public function getOrdersPerMonth(): Collection
{
    return Order::selectRaw('MONTH(created_at) as month, COUNT(*) as total')
        ->whereYear('created_at', now()->year)
        ->groupBy('month')
        ->orderBy('month')
        ->get();
}
```

---

### 3.6 Hal-Hal yang DILARANG dalam Query

```php
// ❌ DILARANG — select * (mengambil semua kolom)
Order::all();
Order::get();
Order::where('status', 'pending')->get();

// ❌ DILARANG — filter/sorting di PHP setelah query
$orders = Order::all()->sortBy('created_at')->take(10);
// ✅ Lakukan di query
$orders = Order::select('id', 'order_code', 'status', 'created_at')
    ->latest()->limit(10)->get();

// ❌ DILARANG — query di dalam loop
foreach ($orderIds as $id) {
    $order = Order::find($id); // query per iterasi
}
// ✅ Ambil sekaligus
$orders = Order::select('id', 'order_code', 'status')
    ->whereIn('id', $orderIds)->get()->keyBy('id');

// ❌ DILARANG — raw SQL tanpa binding (SQL injection risk)
DB::select("SELECT * FROM orders WHERE status = '$status'");
// ✅ Gunakan binding
DB::select('SELECT id, order_code FROM orders WHERE status = ?', [$status]);

// ❌ DILARANG — load relasi yang tidak dipakai
$order = Order::with(['client', 'documents', 'trackingLogs', 'activeAssignment'])->find($id);
// tampilkan hanya status → tidak butuh semua relasi itu
// ✅ Load hanya yang dibutuhkan sesuai konteks
$order = Order::select('id', 'order_code', 'status')->find($id);
```

---

## 4. ATURAN REACT — FRONTEND

### 4.1 Struktur Komponen

```
resources/js/
├── Components/
│   ├── Common/      → komponen reusable (Button, Badge, Table, Modal, dll)
│   ├── Order/       → komponen spesifik modul order
│   ├── Tracking/    → komponen spesifik modul tracking
│   └── Dashboard/   → komponen spesifik dashboard
├── Pages/           → halaman (dipanggil Inertia dari Controller)
├── Hooks/           → custom hooks (useOrderList, useDashboardStats, dll)
├── Utils/           → fungsi helper murni (formatDate, formatRupiah, dll)
└── Constants/       → nilai konstan (ORDER_STATUS, USER_ROLES, dll)
```

---

### 4.2 Functional Component — Wajib

```jsx
// ❌ DILARANG — Class Component
class OrderList extends React.Component {
    render() { return <div>...</div> }
}

// ✅ WAJIB — Functional Component
const OrderList = ({ orders, pagination }) => {
    return <div>...</div>
}

export default OrderList;
```

---

### 4.3 Pemisahan Logic & UI

Logic yang bisa dipisahkan WAJIB masuk ke Custom Hook.

```jsx
// ❌ SALAH — logic dan UI campur dalam satu komponen besar
const OrdersPage = () => {
    const [orders, setOrders] = useState([]);
    const [filters, setFilters] = useState({});
    const [loading, setLoading] = useState(false);
    // ... 50 baris logic ...

    return (
        // ... 100 baris JSX ...
    );
};

// ✅ BENAR — logic di custom hook, komponen hanya render UI
// Hooks/useOrderList.js
export const useOrderList = (initialFilters = {}) => {
    const [filters, setFilters] = useState(initialFilters);

    const updateFilter = (key, value) => {
        setFilters(prev => ({ ...prev, [key]: value }));
        router.get(route('orders.index'), { ...filters, [key]: value }, {
            preserveState: true,
            replace: true,
        });
    };

    return { filters, updateFilter };
};

// Pages/Orders/Index.jsx — hanya render UI
const OrdersIndex = ({ orders }) => {
    const { filters, updateFilter } = useOrderList();

    return (
        <AppLayout>
            <PageHeader title="Daftar Order" />
            <OrderFilterBar filters={filters} onChange={updateFilter} />
            <OrderTable orders={orders.data} />
            <Pagination meta={orders.meta} />
        </AppLayout>
    );
};
```

---

### 4.4 Penamaan — Konvensi Wajib

| Apa | Format | Contoh |
|---|---|---|
| Komponen | PascalCase | `OrderStatusBadge`, `DataTable` |
| File komponen | PascalCase + .jsx | `OrderStatusBadge.jsx` |
| Custom Hook | use + PascalCase | `useOrderList`, `useDriverStatus` |
| File hook | use + PascalCase + .js | `useOrderList.js` |
| Fungsi utils | camelCase | `formatDate`, `formatRupiah` |
| File utils | camelCase + .js | `formatDate.js` |
| Konstanta | UPPER_SNAKE_CASE | `ORDER_STATUS`, `USER_ROLES` |
| Props | camelCase | `onStatusChange`, `isLoading` |
| Event handler | handle + Noun / on + Noun | `handleSubmit`, `onFilterChange` |

---

### 4.5 Props — Selalu Jelas dan Terdokumentasi

```jsx
// ❌ SALAH — props tidak jelas
const OrderCard = ({ data, fn, flag }) => { ... }

// ✅ BENAR — props deskriptif dengan PropTypes
import PropTypes from 'prop-types';

const OrderCard = ({ order, onAssign, isLoading }) => {
    return (
        <div>
            <span className="font-mono text-sm">{order.order_code}</span>
            <StatusBadge status={order.status} />
            <button onClick={() => onAssign(order.id)} disabled={isLoading}>
                Assign Driver
            </button>
        </div>
    );
};

OrderCard.propTypes = {
    order: PropTypes.shape({
        id:         PropTypes.number.isRequired,
        order_code: PropTypes.string.isRequired,
        status:     PropTypes.string.isRequired,
    }).isRequired,
    onAssign:  PropTypes.func.isRequired,
    isLoading: PropTypes.bool,
};

OrderCard.defaultProps = {
    isLoading: false,
};
```

---

### 4.6 Hal yang DILARANG di React

```jsx
// ❌ DILARANG — logic kompleks langsung di JSX
return (
    <div>
        {orders.filter(o => o.status === 'pending')
               .sort((a, b) => new Date(b.created_at) - new Date(a.created_at))
               .slice(0, 5)
               .map(o => <OrderCard key={o.id} order={o} />)}
    </div>
);
// ✅ Pindahkan ke variabel
const recentPendingOrders = orders
    .filter(o => o.status === ORDER_STATUS.PENDING)
    .sort((a, b) => new Date(b.created_at) - new Date(a.created_at))
    .slice(0, 5);

return (
    <div>
        {recentPendingOrders.map(o => <OrderCard key={o.id} order={o} />)}
    </div>
);

// ❌ DILARANG — hardcode string status/role
if (user.role === 'superadmin') { ... }
// ✅ Gunakan Constants
import { USER_ROLES } from '@/Constants/userRoles';
if (user.role === USER_ROLES.SUPERADMIN) { ... }

// ❌ DILARANG — inline style
<div style={{ color: '#F59E0B', fontSize: '14px' }}>
// ✅ Gunakan Tailwind class dari design token
<div className="text-accent-primary text-base">

// ❌ DILARANG — index sebagai key di list yang bisa berubah urutan
{orders.map((order, index) => <OrderCard key={index} order={order} />)}
// ✅ Gunakan id unik
{orders.map(order => <OrderCard key={order.id} order={order} />)}

// ❌ DILARANG — komponen tanpa loading state
const OrdersPage = ({ orders }) => <OrderTable orders={orders} />;
// ✅ Selalu tangani loading dan empty state
const OrdersPage = ({ orders }) => {
    if (!orders) return <TableSkeleton />;
    if (orders.data.length === 0) return <EmptyState message="Belum ada order." />;
    return <OrderTable orders={orders.data} />;
};
```

---

### 4.7 Inertia JS — Aturan Penggunaan

```jsx
import { Link, router, useForm, usePage } from '@inertiajs/react';

// ✅ Navigasi — gunakan Link atau router, bukan <a href>
<Link href={route('orders.show', order.id)}>Detail</Link>

// ✅ Form submit — gunakan useForm dari Inertia
const { data, setData, post, processing, errors } = useForm({
    client_id: '',
    weight_kg: '',
});

const handleSubmit = (e) => {
    e.preventDefault();
    post(route('orders.store'));
};

// ✅ Akses shared data (auth user, flash message)
const { auth, flash } = usePage().props;

// ✅ Visit dengan preserve state (untuk filter/search)
router.get(route('orders.index'), filters, {
    preserveState: true,
    replace: true,
});
```

---

## 5. ATURAN DESAIN & UI

### 5.1 Design System — Wajib Ikuti DESIGN.md

Seluruh keputusan visual WAJIB mengacu pada file `DESIGN.md`. Tidak ada pengecualian.

**Yang WAJIB menggunakan token dari DESIGN.md:**
- Semua warna → gunakan CSS variable atau Tailwind token (`bg-bg-elevated`, `text-content-primary`)
- Semua ukuran font → gunakan skala tipografi dari DESIGN.md
- Semua spacing → kelipatan 4px
- Semua border radius → gunakan skala dari DESIGN.md

### 5.2 Komponen UI — Gunakan yang Sudah Ada

```jsx
// ❌ DILARANG — buat badge status sendiri secara inline
<span style={{ background: 'green', color: 'white' }}>Delivered</span>

// ✅ WAJIB — gunakan komponen StatusBadge yang sudah ada
import StatusBadge from '@/Components/Common/StatusBadge';
<StatusBadge status={order.status} />

// ❌ DILARANG — buat tabel sendiri
<table><tr><td>{order.code}</td></tr></table>

// ✅ WAJIB — gunakan komponen DataTable
import DataTable from '@/Components/Common/DataTable';
<DataTable columns={columns} data={orders} />
```

### 5.3 Loading State — Wajib Ada Skeleton

```jsx
// ❌ DILARANG — tidak ada loading state
const Dashboard = ({ stats }) => <StatsGrid stats={stats} />;

// ✅ WAJIB — skeleton saat loading, bukan spinner kosong
const Dashboard = ({ stats }) => {
    if (!stats) {
        return (
            <div className="grid grid-cols-4 gap-4">
                {[...Array(4)].map((_, i) => (
                    <div key={i} className="skeleton h-28 rounded-lg" />
                ))}
            </div>
        );
    }
    return <StatsGrid stats={stats} />;
};
```

### 5.4 Empty State — Wajib Ada Panduan

```jsx
// ❌ DILARANG — kosong tanpa informasi
{orders.length === 0 && <p>No data</p>}

// ✅ WAJIB — empty state yang informatif
import EmptyState from '@/Components/Common/EmptyState';

{orders.length === 0 && (
    <EmptyState
        icon={Package}
        title="Belum ada order"
        description="Order baru yang masuk akan muncul di sini secara otomatis."
        action={canCreate && (
            <Link href={route('orders.create')} className="btn-primary">
                + Buat Order Baru
            </Link>
        )}
    />
)}
```

### 5.5 Ikon — Hanya Lucide React

```jsx
// ❌ DILARANG — emoji sebagai icon
<button>📦 Buat Order</button>

// ❌ DILARANG — mix library icon (FontAwesome + HeroIcons + Lucide)
import { FaPackage } from 'react-icons/fa';

// ✅ WAJIB — hanya Lucide React
import { Package, Truck, FileText } from 'lucide-react';
<button><Package size={16} /> Buat Order</button>
```

---

## 6. ATURAN PERFORMA & OPTIMASI

### 6.1 Ringkasan Aturan Performa

| Konteks | Aturan |
|---|---|
| Query apapun | `SELECT` hanya kolom yang ditampilkan di UI |
| Relasi | Selalu `with('relasi:id,kolom')` — jangan akses relasi tanpa eager load |
| Loop | Jangan query di dalam loop — gunakan `whereIn` |
| Data besar | Gunakan `chunk(200, ...)` |
| Data statis | Cache dengan Redis — TTL sesuai frekuensi perubahan |
| Laporan berat | Jalankan via Queue, jangan saat request berlangsung |
| Frontend | Lazy load halaman yang jarang dibuka |
| Gambar/file | Kompresi sebelum upload, simpan path saja di DB |

### 6.2 Pagination — Selalu Wajib untuk List

```php
// ❌ DILARANG — ambil semua data tanpa pagination
$orders = Order::select('id', 'order_code', 'status')->get();

// ✅ WAJIB — selalu paginate untuk list data
$orders = Order::select('id', 'order_code', 'status', 'client_id', 'scheduled_at')
    ->with('client:id,company_name')
    ->latest()
    ->paginate(25);
```

### 6.3 Queue untuk Proses Berat

```php
// ❌ DILARANG — jalankan proses berat saat request
public function store(CreateOrderRequest $request): RedirectResponse
{
    $order = $this->orderService->createOrder($request->validated());
    Mail::to($admins)->send(new OrderCreatedMail($order)); // blokir response
    return redirect()->route('orders.index');
}

// ✅ BENAR — dispatch ke queue, response langsung balik
public function store(CreateOrderRequest $request): RedirectResponse
{
    $order = $this->orderService->createOrder($request->validated());
    // event akan di-handle listener yang sudah di-queue
    event(new OrderCreated($order));
    return redirect()->route('orders.index')->with('success', 'Order berhasil dibuat.');
}
```

### 6.4 Response Resource — Jangan Expose Data Berlebihan

```php
// ❌ DILARANG — return model langsung (expose semua kolom)
return response()->json($order);

// ✅ BENAR — gunakan API Resource dengan kolom yang dikontrol
class OrderResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'           => $this->id,
            'order_code'   => $this->order_code,
            'status'       => $this->status,
            'status_label' => $this->status->label(),
            'client'       => [
                'id'   => $this->client->id,
                'name' => $this->client->company_name,
            ],
            'scheduled_at' => $this->scheduled_at?->format('d M Y, H:i'),
        ];
    }
}
```

---

## 7. ATURAN KEAMANAN

### 7.1 Otorisasi — Selalu Gunakan Policy

```php
// ❌ DILARANG — cek role secara manual di controller
if (auth()->user()->hasRole('admin')) {
    // lanjut
}

// ✅ BENAR — gunakan Policy
$this->authorize('create', Order::class);

// ✅ BENAR — atau gunakan middleware di route
Route::post('/orders', [OrderController::class, 'store'])
    ->middleware('can:orders.create');
```

### 7.2 Data Publik — Minimkan yang Ditampilkan

```php
// ✅ BENAR — tracking publik: hanya data yang aman
// TIDAK BOLEH ada: nama driver, nomor polisi, harga, nama klien lengkap
return [
    'order_code'   => $order->order_code,
    'status'       => $order->status->label(),
    'scheduled_at' => $order->scheduled_at?->format('d M Y'),
    'delivered_at' => $order->delivered_at?->format('d M Y, H:i'),
    'timeline'     => $logs->map(fn($log) => [
        'status'     => $log->status,
        'notes'      => $log->notes,
        'created_at' => $log->created_at->format('d M Y, H:i'),
    ]),
];
```

### 7.3 Aturan Keamanan Lainnya

- WAJIB: semua endpoint yang butuh auth menggunakan middleware `auth`
- WAJIB: endpoint publik menggunakan rate limiting (`throttle:10,1`)
- WAJIB: validasi file upload (type, size) sebelum simpan
- WAJIB: gunakan `Storage::disk()` untuk simpan file — jangan path manual
- DILARANG: simpan password, token, atau data sensitif dalam bentuk plain text
- DILARANG: log data sensitif (password, token) ke file log

---

## 8. ATURAN GIT & KOLABORASI

### 8.1 Nama Branch

```
main          → production, hanya bisa di-merge via PR
develop       → staging/development
feature/nama  → fitur baru       contoh: feature/order-assignment
fix/nama      → bugfix           contoh: fix/tracking-status-sync
hotfix/nama   → fix kritis       contoh: hotfix/order-code-duplicate
```

### 8.2 Format Commit Message

```
type(scope): deskripsi singkat dalam bahasa Indonesia

Contoh:
feat(order): tambah validasi berat maksimal per kendaraan
fix(tracking): perbaiki N+1 query di halaman daftar tracking
refactor(service): pisahkan OrderService menjadi lebih modular
style(ui): sesuaikan badge status dengan DESIGN.md
chore(db): tambah index pada kolom order_code dan status
```

| Type | Kapan Dipakai |
|---|---|
| `feat` | Fitur baru |
| `fix` | Bugfix |
| `refactor` | Refactor kode tanpa ubah behavior |
| `style` | Perubahan UI/CSS |
| `chore` | Konfigurasi, dependency, migration |
| `test` | Penambahan atau perbaikan test |
| `docs` | Perubahan dokumentasi |

### 8.3 Aturan Pull Request

- PR wajib di-review minimal 1 developer lain sebelum di-merge
- PR tidak boleh lebih dari 400 baris perubahan — pecah jika terlalu besar
- Setiap PR wajib include: deskripsi perubahan, cara test, screenshot UI (jika ada perubahan frontend)
- PR yang melanggar RULES.md ini akan langsung ditolak

---

## 9. CHECKLIST SEBELUM PUSH

Jalankan checklist ini sebelum setiap commit/push. Kode yang tidak lolos checklist ini TIDAK BOLEH di-push.

### Backend
- [ ] Tidak ada `Order::all()` atau `->get()` tanpa `->select()`
- [ ] Tidak ada query di dalam loop
- [ ] Semua relasi yang diakses sudah di-eager load dengan `with()`
- [ ] Tidak ada business logic di Controller
- [ ] Semua validasi ada di FormRequest
- [ ] Tidak ada `env()` langsung — semua lewat `config()`
- [ ] Tidak ada string status hardcode — semua pakai Enum
- [ ] Operasi multi-tabel dibungkus `DB::transaction()`
- [ ] Proses berat (notifikasi, export) didispatch ke Queue

### Frontend
- [ ] Tidak ada `select *` equivalent di sisi frontend (jangan kirim data yang tidak ditampilkan)
- [ ] Setiap list punya loading state (skeleton) dan empty state
- [ ] Tidak ada logic kompleks langsung di JSX
- [ ] Semua status/role check menggunakan Constants — tidak ada string hardcode
- [ ] Tidak ada inline style — semua pakai Tailwind class
- [ ] Tidak ada Class Component — semua Functional Component
- [ ] Props sudah didefinisikan dengan PropTypes

### Desain
- [ ] Warna menggunakan CSS variable atau Tailwind token dari DESIGN.md
- [ ] Font, ukuran, dan spacing sesuai design token
- [ ] Badge status menggunakan komponen `StatusBadge`
- [ ] Tabel menggunakan komponen `DataTable`
- [ ] Ikon menggunakan Lucide React
- [ ] Dicek di resolusi 1280px (desktop) dan 375px (mobile untuk driver)

### Database
- [ ] Migration baru sudah punya index yang tepat
- [ ] Foreign key sudah ada constraint `onDelete`
- [ ] Tidak ada raw SQL tanpa binding parameter

---

*Dokumen ini adalah living document — update jika ada keputusan teknis baru yang disepakati bersama.*
*Versi terakhir harus selalu ada di root repository dan dibaca oleh setiap developer baru.*

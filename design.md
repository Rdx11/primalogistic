# DESIGN SYSTEM — TMS PRIMALOGI
## Panduan Desain Frontend untuk Developer

> Dokumen ini adalah acuan utama tampilan aplikasi TMS Primalogi.
> Seluruh developer WAJIB membaca dan mengikuti panduan ini sebelum menulis kode frontend apapun.
> Tujuan: menghasilkan UI yang terasa didesain manusia — bukan hasil generate AI.

---

## 1. FILOSOFI DESAIN

### Tone & Karakter
Primalogi adalah perusahaan logistik material konstruksi — bukan startup fintech atau platform edukasi. Desainnya harus mencerminkan:

- **Profesional tapi tidak kaku** — terasa seperti tool kerja yang serius, bukan mainan
- **Dense tapi tidak sesak** — banyak informasi, tapi tersusun rapi dengan whitespace yang disengaja
- **Dark-first** — tema gelap sebagai default, cocok untuk penggunaan seharian di lapangan/kantor
- **Subtle, bukan flashy** — animasi ada tapi tidak mengganggu; aksen warna dipakai dengan tepat

### Inspirasi Visual
Mengacu pada gaya **BuildWithAngga** — clean dark dashboard dengan:
- Sidebar navigasi yang compact dan ikonik
- Card-based layout untuk data
- Typography yang kontras dan mudah dibaca
- Warna aksen tunggal yang kuat (bukan pelangi warna-warni)
- Tabel data yang rapi dengan row hover state

### Anti-Pattern — Yang TIDAK BOLEH Dilakukan
- ❌ Gradient ungu-ke-biru sebagai background utama
- ❌ Card dengan shadow tebal dan border radius terlalu bulat (>16px)
- ❌ Font Inter atau Roboto — terlalu generik
- ❌ Warna-warni berlebihan dalam satu halaman (>3 warna aksen)
- ❌ Animasi loading spinner di mana-mana
- ❌ Empty state yang hanya teks "No data found"
- ❌ Form yang tidak punya label — hanya placeholder
- ❌ Button dengan warna berbeda-beda tanpa hierarki yang jelas
- ❌ Padding yang tidak konsisten antar halaman

---

## 2. COLOR PALETTE

### Warna Utama (Light Theme — Default untuk Landing Page)

```css
:root {
  /* Background layers — dari paling terang ke subtle */
  --bg-base:       #FFFFFF;   /* Background paling dalam, body utama */
  --bg-surface:    #F8FAFC;   /* Section background, card container */
  --bg-elevated:   #FFFFFF;   /* Card, modal, dropdown */
  --bg-overlay:    #F1F5F9;   /* Hover state, subtle background */
  --bg-subtle:     #E2E8F0;   /* Border yang terlihat, divider */

  /* Aksen utama — Blue Modern. Representasi kepercayaan, profesional, teknologi */
  --accent-primary:   #2563EB;   /* Tombol utama, link aktif, highlight - Blue 600 */
  --accent-hover:     #1D4ED8;   /* Hover state tombol utama - Blue 700 */
  --accent-light:     #DBEAFE;   /* Background aksen yang subtle - Blue 100 */
  --accent-muted:     #93C5FD;   /* Aksen secondary - Blue 300 */
  --accent-dark:      #1E40AF;   /* Aksen dark variant - Blue 800 */

  /* Text hierarchy */
  --text-primary:    #0F172A;   /* Judul, label penting - Slate 900 */
  --text-secondary:  #475569;   /* Deskripsi, meta info - Slate 600 */
  --text-muted:      #94A3B8;   /* Placeholder, disabled - Slate 400 */
  --text-inverse:    #FFFFFF;   /* Teks di atas background gelap */

  /* Semantic colors */
  --color-success:   #10B981;   /* Delivered, active, berhasil */
  --color-warning:   #F59E0B;   /* Pending, on-delivery, perhatian */
  --color-danger:    #EF4444;   /* Cancelled, error, hapus */
  --color-info:      #3B82F6;   /* Confirmed, informasi */
  --color-neutral:   #6B7280;   /* Inactive, archived */

  /* Semantic muted (background badge) */
  --color-success-bg:  #D1FAE5;
  --color-warning-bg:  #FEF3C7;
  --color-danger-bg:   #FEE2E2;
  --color-info-bg:     #DBEAFE;
  --color-neutral-bg:  #F3F4F6;

  /* Border */
  --border-default:  #E2E8F0;
  --border-strong:   #CBD5E1;
  --border-accent:   #93C5FD;

  /* Sidebar width */
  --sidebar-width:         240px;
  --sidebar-width-compact: 64px;
}
```

### Dark Theme (untuk Dashboard Internal)

```css
[data-theme="dark"] {
  --bg-base:       #0F172A;
  --bg-surface:    #1E293B;
  --bg-elevated:   #334155;
  --bg-overlay:    #475569;
  --bg-subtle:     #64748B;

  --accent-primary:   #3B82F6;
  --accent-hover:     #2563EB;
  --accent-light:     #1E3A8A;
  --accent-muted:     #1E40AF;

  --text-primary:    #F1F5F9;
  --text-secondary:  #94A3B8;
  --text-muted:      #64748B;
  --text-inverse:    #0F172A;

  --color-success-bg:  #064E3B;
  --color-warning-bg:  #78350F;
  --color-danger-bg:   #7F1D1D;
  --color-info-bg:     #1E3A8A;

  --border-default:  rgba(255,255,255,0.1);
  --border-strong:   rgba(255,255,255,0.2);
}
```

---

## 3. TIPOGRAFI

### Font yang Digunakan

```html
<!-- Di <head> HTML atau di app.css -->
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
```

```css
:root {
  --font-sans:  'Plus Jakarta Sans', sans-serif;  /* Semua teks UI */
  --font-mono:  'JetBrains Mono', monospace;       /* Kode, ID, nomor order */
}
```

**Kenapa Plus Jakarta Sans?**
Punya karakter yang lebih geometric dan sedikit lebih tegas dibanding Inter — cocok untuk aplikasi dashboard yang perlu terasa modern dan profesional. Buatan desainer Indonesia, selaras dengan konteks Primalogi.

### Skala Tipografi

```css
/* Heading */
--text-xs:   11px;   /* Label badge, caption tabel */
--text-sm:   13px;   /* Meta info, helper text */
--text-base: 14px;   /* Body text, tabel data, form */
--text-md:   16px;   /* Sub-heading, card title */
--text-lg:   20px;   /* Page section title */
--text-xl:   24px;   /* KPI number, stat besar */
--text-2xl:  32px;   /* Page title utama */

/* Weight */
--weight-normal:   400;
--weight-medium:   500;
--weight-semibold: 600;
--weight-bold:     700;

/* Line height */
--leading-tight:  1.3;   /* Heading */
--leading-normal: 1.5;   /* Body */
--leading-loose:  1.7;   /* Paragraf panjang */
```

### Aturan Penggunaan Tipografi
- **Page title** (h1): `text-2xl`, `weight-bold`, `text-primary`
- **Section title** (h2): `text-lg`, `weight-semibold`, `text-primary`
- **Card title**: `text-md`, `weight-semibold`, `text-primary`
- **Body / tabel**: `text-base`, `weight-normal`, `text-secondary`
- **Label form**: `text-sm`, `weight-medium`, `text-secondary`
- **Badge / chip**: `text-xs`, `weight-semibold`
- **Nomor order / kode**: `font-mono`, `text-sm`, `text-primary`
- **KPI angka besar**: `text-xl` atau `text-2xl`, `weight-bold`, `text-primary`

---

## 4. SPACING SYSTEM

Gunakan skala 4px — semua jarak adalah kelipatan 4.

```css
--space-1:   4px;
--space-2:   8px;
--space-3:   12px;
--space-4:   16px;
--space-5:   20px;
--space-6:   24px;
--space-8:   32px;
--space-10:  40px;
--space-12:  48px;
--space-16:  64px;
```

### Panduan Penggunaan Spacing
- **Padding dalam card**: `space-4` (16px) atau `space-6` (24px)
- **Gap antar card di grid**: `space-4` (16px) atau `space-6` (24px)
- **Padding sidebar item**: vertical `space-2` (8px), horizontal `space-3` (12px)
- **Margin antar section**: `space-8` (32px)
- **Gap antar form field**: `space-4` (16px)
- **Padding button**: vertical `space-2` (8px), horizontal `space-4` (16px)

---

## 5. BORDER RADIUS

```css
--radius-sm:   4px;    /* Badge, chip, tag kecil */
--radius-md:   8px;    /* Button, input, small card */
--radius-lg:   12px;   /* Card utama, modal */
--radius-xl:   16px;   /* Card featured, panel besar */
--radius-full: 9999px; /* Avatar, toggle, pill badge */
```

---

## 6. LAYOUT STRUKTUR HALAMAN

### Layout Utama (Dashboard Internal)

```
┌─────────────────────────────────────────────────────┐
│  SIDEBAR (240px)  │  TOPBAR (full width - 240px)    │
│                   ├─────────────────────────────────┤
│  Logo Primalogi   │                                 │
│  ─────────────    │   MAIN CONTENT AREA             │
│  Nav Items        │                                 │
│  - Dashboard      │   Page Header                   │
│  - Orders         │   ─────────────────────────     │
│  - Tracking       │   Content (grid/table/form)     │
│  - Documents      │                                 │
│  - Carriers       │                                 │
│  - Reports        │                                 │
│  - Drivers        │                                 │
│  - Settings       │                                 │
│  ─────────────    │                                 │
│  User Profile     │                                 │
└───────────────────┴─────────────────────────────────┘
```

### Sidebar

```css
.sidebar {
  width: var(--sidebar-width);       /* 240px */
  background: var(--bg-surface);     /* #13161E */
  border-right: 1px solid var(--border-default);
  height: 100vh;
  position: fixed;
  left: 0;
  top: 0;
  display: flex;
  flex-direction: column;
  padding: var(--space-4) 0;
  overflow-y: auto;
}
```

**Sidebar nav item — anatomy:**
```
[icon]  Label teks               [badge opsional]
 16px   text-sm, weight-medium
```

State sidebar item:
- Default: `text-secondary`, icon `opacity: 0.5`
- Hover: `bg-overlay`, `text-primary`, icon `opacity: 0.8`
- Active: `bg-accent-subtle`, `text-accent-primary` (amber), icon `color: accent-primary`, ada border-left 2px amber

### Topbar

```css
.topbar {
  height: 56px;
  background: var(--bg-surface);
  border-bottom: 1px solid var(--border-default);
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 0 var(--space-6);
  position: sticky;
  top: 0;
  z-index: 40;
}
```

Isi topbar (kiri ke kanan):
- Breadcrumb navigasi
- Search bar (opsional, halaman tertentu)
- Notifikasi bell icon + badge
- Avatar user + nama + role badge

### Main Content Area

```css
.main-content {
  margin-left: var(--sidebar-width);
  padding: var(--space-6);
  min-height: 100vh;
  background: var(--bg-base);
}
```

### Page Header (setiap halaman)

```
┌──────────────────────────────────────────────────────┐
│  Page Title (h1)              [Action Button(s)]      │
│  Breadcrumb: Home / Orders                            │
└──────────────────────────────────────────────────────┘
```

---

## 7. KOMPONEN UI

### 7.1 Card

```css
.card {
  background: var(--bg-elevated);      /* #1C2030 */
  border: 1px solid var(--border-default);
  border-radius: var(--radius-lg);     /* 12px */
  padding: var(--space-6);             /* 24px */
}

/* Card dengan header */
.card-header {
  border-bottom: 1px solid var(--border-default);
  padding-bottom: var(--space-4);
  margin-bottom: var(--space-4);
  display: flex;
  align-items: center;
  justify-content: space-between;
}

.card-title {
  font-size: var(--text-md);           /* 16px */
  font-weight: var(--weight-semibold);
  color: var(--text-primary);
}
```

### 7.2 KPI / Stats Card

Dipakai di dashboard untuk menampilkan angka ringkasan.

```
┌──────────────────────────────┐
│  [icon 20px]   Total Order   │  ← label, text-sm, text-secondary
│                              │
│  1,284                       │  ← angka, text-xl, weight-bold, text-primary
│  ▲ +12% dari bulan lalu      │  ← trend, text-xs, color-success
└──────────────────────────────┘
```

```css
.stats-card {
  background: var(--bg-elevated);
  border: 1px solid var(--border-default);
  border-radius: var(--radius-lg);
  padding: var(--space-5) var(--space-6);
  display: flex;
  flex-direction: column;
  gap: var(--space-2);
}

.stats-card__label {
  font-size: var(--text-sm);
  color: var(--text-secondary);
  display: flex;
  align-items: center;
  gap: var(--space-2);
}

.stats-card__value {
  font-size: var(--text-xl);
  font-weight: var(--weight-bold);
  color: var(--text-primary);
  letter-spacing: -0.5px;
}

.stats-card__trend {
  font-size: var(--text-xs);
  font-weight: var(--weight-medium);
}
.stats-card__trend.up   { color: var(--color-success); }
.stats-card__trend.down { color: var(--color-danger); }
```

### 7.3 Button

Hierarki tombol yang jelas — hanya 3 varian yang dipakai:

```css
/* Primary — aksi utama. Maksimal 1 per halaman/section */
.btn-primary {
  background: var(--accent-primary);   /* #F59E0B */
  color: var(--text-inverse);
  font-weight: var(--weight-semibold);
  font-size: var(--text-sm);
  padding: var(--space-2) var(--space-4);
  border-radius: var(--radius-md);
  border: none;
  cursor: pointer;
  transition: background 150ms ease;
}
.btn-primary:hover { background: var(--accent-hover); }

/* Secondary — aksi sekunder */
.btn-secondary {
  background: transparent;
  color: var(--text-primary);
  border: 1px solid var(--border-strong);
  font-size: var(--text-sm);
  font-weight: var(--weight-medium);
  padding: var(--space-2) var(--space-4);
  border-radius: var(--radius-md);
  cursor: pointer;
  transition: background 150ms ease;
}
.btn-secondary:hover { background: var(--bg-overlay); }

/* Danger — aksi merusak (hapus, cancel) */
.btn-danger {
  background: transparent;
  color: var(--color-danger);
  border: 1px solid rgba(239,68,68,0.3);
  font-size: var(--text-sm);
  font-weight: var(--weight-medium);
  padding: var(--space-2) var(--space-4);
  border-radius: var(--radius-md);
  cursor: pointer;
}
.btn-danger:hover { background: var(--color-danger-bg); }

/* Icon Button — tombol ikon saja */
.btn-icon {
  width: 32px;
  height: 32px;
  display: flex;
  align-items: center;
  justify-content: center;
  background: transparent;
  border: 1px solid var(--border-default);
  border-radius: var(--radius-md);
  color: var(--text-secondary);
  cursor: pointer;
}
.btn-icon:hover {
  background: var(--bg-overlay);
  color: var(--text-primary);
}
```

### 7.4 Badge / Status Chip

Untuk menampilkan status order, role user, dll.

```css
.badge {
  display: inline-flex;
  align-items: center;
  gap: 4px;
  padding: 2px 8px;
  border-radius: var(--radius-sm);
  font-size: var(--text-xs);
  font-weight: var(--weight-semibold);
  letter-spacing: 0.3px;
  text-transform: uppercase;
}

/* Varian per status order */
.badge-pending    { background: var(--color-warning-bg); color: var(--color-warning); }
.badge-confirmed  { background: var(--color-info-bg);    color: var(--color-info); }
.badge-assigned   { background: #0D1F2D;                 color: #60A5FA; }
.badge-ondelivery { background: var(--color-warning-bg); color: #FCD34D; }
.badge-delivered  { background: var(--color-success-bg); color: var(--color-success); }
.badge-cancelled  { background: var(--color-danger-bg);  color: var(--color-danger); }
```

Setiap badge status punya dot indicator di sebelah kiri:
```jsx
<span className="badge badge-delivered">
  <span className="dot" /> Delivered
</span>
```
```css
.dot {
  width: 5px;
  height: 5px;
  border-radius: 50%;
  background: currentColor;
  flex-shrink: 0;
}
```

### 7.5 Tabel Data

```css
.data-table {
  width: 100%;
  border-collapse: collapse;
  font-size: var(--text-base);        /* 14px */
}

.data-table thead tr {
  border-bottom: 1px solid var(--border-strong);
}

.data-table th {
  padding: var(--space-3) var(--space-4);
  text-align: left;
  font-size: var(--text-xs);
  font-weight: var(--weight-semibold);
  color: var(--text-muted);
  text-transform: uppercase;
  letter-spacing: 0.5px;
  white-space: nowrap;
}

.data-table td {
  padding: var(--space-3) var(--space-4);
  color: var(--text-secondary);
  border-bottom: 1px solid var(--border-default);
  vertical-align: middle;
}

.data-table tbody tr {
  transition: background 100ms ease;
}

.data-table tbody tr:hover {
  background: var(--bg-overlay);
}

/* Kolom nomor order — gunakan font mono */
.data-table td.order-code {
  font-family: var(--font-mono);
  font-size: var(--text-sm);
  color: var(--text-primary);
}
```

### 7.6 Form & Input

```css
.form-group {
  display: flex;
  flex-direction: column;
  gap: var(--space-2);
}

.form-label {
  font-size: var(--text-sm);
  font-weight: var(--weight-medium);
  color: var(--text-secondary);
}

/* Label wajib ditandai */
.form-label.required::after {
  content: ' *';
  color: var(--color-danger);
}

.form-input {
  width: 100%;
  background: var(--bg-overlay);
  border: 1px solid var(--border-default);
  border-radius: var(--radius-md);
  padding: var(--space-2) var(--space-3);
  font-size: var(--text-base);
  color: var(--text-primary);
  font-family: var(--font-sans);
  transition: border 150ms ease;
  outline: none;
}

.form-input::placeholder {
  color: var(--text-muted);
}

.form-input:focus {
  border-color: var(--accent-primary);
  box-shadow: 0 0 0 3px var(--accent-subtle);
}

.form-input.error {
  border-color: var(--color-danger);
}

.form-error-message {
  font-size: var(--text-xs);
  color: var(--color-danger);
  margin-top: 2px;
}

.form-helper {
  font-size: var(--text-xs);
  color: var(--text-muted);
}
```

### 7.7 Modal / Dialog

```css
.modal-overlay {
  position: fixed;
  inset: 0;
  background: rgba(0,0,0,0.6);
  backdrop-filter: blur(2px);
  z-index: 100;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: var(--space-4);
}

.modal {
  background: var(--bg-elevated);
  border: 1px solid var(--border-strong);
  border-radius: var(--radius-xl);
  padding: var(--space-6);
  width: 100%;
  max-width: 480px;
  max-height: 90vh;
  overflow-y: auto;
}

.modal-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: var(--space-5);
}

.modal-title {
  font-size: var(--text-lg);
  font-weight: var(--weight-semibold);
  color: var(--text-primary);
}
```

### 7.8 Timeline Status (Tracking)

Dipakai di halaman detail order dan halaman tracking publik.

```
  ● Delivered                    16 Jun 2024, 14:32
  │  Barang diterima oleh Budi Santoso
  │
  ● On Delivery                  16 Jun 2024, 09:10
  │  Driver berangkat dari gudang Bekasi
  │
  ● Assigned                     15 Jun 2024, 17:00
  │  Driver: Ahmad, Kendaraan: B 1234 CD
  │
  ○ Confirmed                    15 Jun 2024, 16:45
  │
  ○ Pending                      15 Jun 2024, 16:30
```

```css
.timeline {
  display: flex;
  flex-direction: column;
  gap: 0;
}

.timeline-item {
  display: flex;
  gap: var(--space-4);
  position: relative;
}

/* Garis vertikal */
.timeline-item:not(:last-child)::before {
  content: '';
  position: absolute;
  left: 7px;
  top: 20px;
  bottom: -4px;
  width: 1px;
  background: var(--border-strong);
}

.timeline-dot {
  width: 15px;
  height: 15px;
  border-radius: 50%;
  border: 2px solid var(--border-strong);
  background: var(--bg-base);
  flex-shrink: 0;
  margin-top: 3px;
  z-index: 1;
}

.timeline-dot.active {
  background: var(--accent-primary);
  border-color: var(--accent-primary);
  box-shadow: 0 0 0 3px var(--accent-muted);
}

.timeline-dot.done {
  background: var(--color-success);
  border-color: var(--color-success);
}

.timeline-content {
  padding-bottom: var(--space-6);
}

.timeline-status {
  font-size: var(--text-sm);
  font-weight: var(--weight-semibold);
  color: var(--text-primary);
}

.timeline-time {
  font-size: var(--text-xs);
  color: var(--text-muted);
  font-family: var(--font-mono);
}

.timeline-notes {
  font-size: var(--text-sm);
  color: var(--text-secondary);
  margin-top: var(--space-1);
}
```

### 7.9 Empty State

Jangan tampilkan halaman kosong tanpa ilustrasi dan panduan.

```
        [icon 40px]
     Belum ada order

  Order baru yang masuk akan
  muncul di sini secara otomatis.

     [+ Buat Order Baru]
```

```css
.empty-state {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  padding: var(--space-16) var(--space-8);
  text-align: center;
  gap: var(--space-3);
}

.empty-state__icon {
  width: 40px;
  height: 40px;
  color: var(--text-muted);
  opacity: 0.4;
}

.empty-state__title {
  font-size: var(--text-md);
  font-weight: var(--weight-semibold);
  color: var(--text-secondary);
}

.empty-state__description {
  font-size: var(--text-sm);
  color: var(--text-muted);
  max-width: 280px;
  line-height: var(--leading-loose);
}
```

---

## 8. HALAMAN PER HALAMAN

### 8.1 Dashboard

Grid layout 4 kolom untuk KPI cards, kemudian 2 kolom untuk chart dan tabel terbaru.

```
┌────────┬────────┬────────┬────────┐
│ Total  │ Active │Delivered│Pending │  ← 4 KPI Cards
│ Order  │ Order  │  Today │        │
└────────┴────────┴────────┴────────┘

┌───────────────────┬────────────────┐
│  Order per Bulan  │  Order Terbaru │
│  (Bar Chart)      │  (Table 5 row) │
└───────────────────┴────────────────┘

┌───────────────────────────────────┐
│  On-Time Delivery Rate (progress) │
└───────────────────────────────────┘
```

### 8.2 Halaman Daftar Order (Table View)

```
Page Header: "Daftar Order"     [+ Buat Order]

[Filter: Status] [Filter: Driver] [Filter: Tgl] [🔍 Search]

┌──────────┬──────────┬───────────┬────────┬──────────┬────────┐
│ Order ID │ Klien    │ Tujuan    │ Status │ Driver   │ Aksi   │
├──────────┼──────────┼───────────┼────────┼──────────┼────────┤
│ PML-...  │ PT ABC   │ Bekasi    │ ● Dlvd │ Ahmad    │ ···    │
│ PML-...  │ CV XYZ   │ Depok     │ ● Pend │ —        │ ···    │
└──────────┴──────────┴───────────┴────────┴──────────┴────────┘

                              [< 1 2 3 ... 12 >]
```

### 8.3 Halaman Detail Order

Layout dua kolom: kiri detail order, kanan timeline tracking.

```
┌─────────────────────┬──────────────────────┐
│  Info Order          │  Timeline Tracking   │
│  ─────────────────   │  ─────────────────   │
│  Kode: PML-...       │  ● Delivered 14:32   │
│  Status: [badge]     │  │                   │
│  Klien: PT ABC       │  ● On Delivery 09:10 │
│  Material: Besi      │  │                   │
│  Berat: 2.500 kg     │  ● Assigned 17:00    │
│                      │                      │
│  Dokumen:            │                      │
│  [Surat Jalan] [Inv] │                      │
│                      │                      │
│  [Assign Driver]     │                      │
└─────────────────────┴──────────────────────┘
```

### 8.4 Halaman Tracking Publik (Tanpa Login)

Halaman ini BERBEDA dari layout dashboard internal. Tampil standalone.

```
┌──────────────────────────────────────────────────────┐
│          PRIMALOGI                                   │
│          Cek Status Pengiriman Anda                  │
│                                                      │
│   ┌──────────────────────────────┐ [Cek Status]      │
│   │  Nomor Order: PML-...        │                   │
│   └──────────────────────────────┘                   │
│                                                      │
│   ─────────────── Hasil ─────────────────            │
│                                                      │
│   Order: PML-202406-A3K9RT                           │
│   Status: ● Dalam Perjalanan                         │
│                                                      │
│   [Timeline Status]                                  │
│                                                      │
│                    © 2024 PT Primalogi Logistik      │
└──────────────────────────────────────────────────────┘
```

Background halaman publik: gunakan `--bg-base` (#0D0F14) dengan subtle dot pattern sebagai texture.

---

## 9. ICONOGRAFI

Gunakan **Lucide React** secara konsisten — jangan campur dengan library icon lain.

```bash
npm install lucide-react
```

```jsx
import { Package, Truck, FileText, BarChart3, Users, Settings } from 'lucide-react'
```

### Icon per Menu Sidebar
| Menu | Icon |
|---|---|
| Dashboard | `LayoutDashboard` |
| Orders | `Package` |
| Tracking | `Truck` |
| Documents | `FileText` |
| Carriers | `Building2` |
| Drivers | `User` |
| Vehicles | `Car` |
| Reports | `BarChart3` |
| Settings | `Settings` |

### Ukuran Icon
- Sidebar nav: `16px`
- Tombol icon: `16px`
- Empty state: `40px`
- KPI card: `18px`
- Topbar: `18px`

---

## 10. ANIMASI & TRANSISI

Animasi harus subtle — memperhalus interaksi, bukan menarik perhatian.

```css
/* Transisi default untuk semua interaksi hover */
* { transition: color 150ms ease, background 150ms ease, border-color 150ms ease, opacity 150ms ease; }

/* Fade in untuk halaman/card yang muncul */
@keyframes fadeInUp {
  from {
    opacity: 0;
    transform: translateY(8px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.animate-fade-in-up {
  animation: fadeInUp 200ms ease forwards;
}

/* Stagger untuk grid KPI cards */
.stats-card:nth-child(1) { animation-delay: 0ms; }
.stats-card:nth-child(2) { animation-delay: 50ms; }
.stats-card:nth-child(3) { animation-delay: 100ms; }
.stats-card:nth-child(4) { animation-delay: 150ms; }

/* Skeleton loading untuk table/card */
@keyframes shimmer {
  0%   { background-position: -200% 0; }
  100% { background-position: 200% 0; }
}

.skeleton {
  background: linear-gradient(
    90deg,
    var(--bg-elevated) 25%,
    var(--bg-overlay) 50%,
    var(--bg-elevated) 75%
  );
  background-size: 200% 100%;
  animation: shimmer 1.5s infinite;
  border-radius: var(--radius-sm);
}
```

### Aturan Animasi
- Durasi maksimal: 300ms untuk transisi, 500ms untuk animasi masuk
- Gunakan `ease` atau `ease-out` — jangan `linear`
- Jangan animasi sesuatu yang diinteraksi pengguna langsung (input, scroll)
- Skeleton loading WAJIB ditampilkan saat data sedang fetch — jangan spinner berputar

---

## 11. RESPONSIVE BEHAVIOR

Aplikasi ini primary diakses dari **desktop/laptop** (admin, dispatcher, manajer). Driver menggunakan mobile.

```css
/* Breakpoints */
--breakpoint-sm:  640px;   /* Mobile driver */
--breakpoint-md:  768px;   /* Tablet */
--breakpoint-lg:  1024px;  /* Laptop */
--breakpoint-xl:  1280px;  /* Desktop target utama */
```

### Perilaku per Screen Size

| Screen | Sidebar | Layout |
|---|---|---|
| < 768px (mobile) | Hidden, toggle via hamburger | 1 kolom penuh |
| 768px – 1024px | Compact (icon only, 64px) | 2 kolom |
| > 1024px | Full (240px) | Normal |

Untuk halaman **Driver** (mobile-first):
- Card besar untuk setiap order
- Tombol aksi besar dan mudah di-tap
- Status timeline vertikal penuh layar

---

## 12. TAILWIND CSS CONFIG

Terjemahkan design tokens ke Tailwind config agar bisa dipakai dengan class utility.

```js
// tailwind.config.js
module.exports = {
  darkMode: ['class', '[data-theme="dark"]'],
  content: ['./resources/js/**/*.{jsx,js}'],
  theme: {
    extend: {
      colors: {
        bg: {
          base:     '#0D0F14',
          surface:  '#13161E',
          elevated: '#1C2030',
          overlay:  '#252A3A',
          subtle:   '#2E3347',
        },
        accent: {
          primary: '#F59E0B',
          hover:   '#D97706',
          muted:   '#92400E',
          subtle:  '#1C1508',
        },
        content: {
          primary:   '#F1F5F9',
          secondary: '#94A3B8',
          muted:     '#4B5563',
        },
      },
      fontFamily: {
        sans: ['Plus Jakarta Sans', 'sans-serif'],
        mono: ['JetBrains Mono', 'monospace'],
      },
      fontSize: {
        'xs':   ['11px', { lineHeight: '1.4' }],
        'sm':   ['13px', { lineHeight: '1.5' }],
        'base': ['14px', { lineHeight: '1.5' }],
        'md':   ['16px', { lineHeight: '1.4' }],
        'lg':   ['20px', { lineHeight: '1.3' }],
        'xl':   ['24px', { lineHeight: '1.2' }],
        '2xl':  ['32px', { lineHeight: '1.1' }],
      },
      borderRadius: {
        'sm': '4px',
        'md': '8px',
        'lg': '12px',
        'xl': '16px',
      },
      spacing: {
        '1': '4px',
        '2': '8px',
        '3': '12px',
        '4': '16px',
        '5': '20px',
        '6': '24px',
        '8': '32px',
        '10': '40px',
        '12': '48px',
        '16': '64px',
      },
    },
  },
}
```

---

## 13. CHECKLIST SEBELUM PUSH CODE

Sebelum setiap PR di-merge, pastikan:

### Visual
- [ ] Warna menggunakan CSS variable atau Tailwind token — tidak ada hex hardcode di JSX
- [ ] Semua teks menggunakan ukuran dan weight dari design system
- [ ] Spacing menggunakan kelipatan 4px
- [ ] Tidak ada warna aksen baru yang tidak ada di palette

### Komponen
- [ ] Badge status menggunakan komponen `StatusBadge` — bukan teks biasa
- [ ] Tabel menggunakan komponen `DataTable` — bukan `<table>` custom
- [ ] Semua tombol aksi utama menggunakan `btn-primary` — konsisten di semua halaman
- [ ] Loading state ada skeleton — bukan spinner atau layar kosong

### Halaman
- [ ] Setiap halaman punya `PageHeader` dengan title dan breadcrumb
- [ ] Empty state ada ilustrasi dan tombol aksi
- [ ] Form punya label (bukan hanya placeholder)
- [ ] Error validasi ditampilkan di bawah field yang error

### Responsive
- [ ] Dicek di layar 1280px (desktop target)
- [ ] Dicek di layar 768px (tablet)
- [ ] Untuk halaman driver: dicek di 375px (mobile)

---

## 14. REFERENSI & RESOURCE

| Resource | URL |
|---|---|
| Font: Plus Jakarta Sans | https://fonts.google.com/specimen/Plus+Jakarta+Sans |
| Font: JetBrains Mono | https://fonts.google.com/specimen/JetBrains+Mono |
| Icon: Lucide React | https://lucide.dev |
| Chart: Recharts | https://recharts.org |
| Tailwind CSS | https://tailwindcss.com/docs |
| Inertia JS React | https://inertiajs.com |

---

*Dokumen ini dibuat sebagai panduan desain untuk tim developer TMS Primalogi.*
*Update dokumen ini jika ada perubahan design decision yang sudah disepakati bersama.*

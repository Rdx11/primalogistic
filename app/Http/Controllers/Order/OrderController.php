<?php

namespace App\Http\Controllers\Order;

use App\Http\Controllers\Controller;
use App\Http\Requests\Order\StoreOrderRequest;
use App\Http\Requests\Order\UpdateOrderRequest;
use App\Services\OrderService;
use App\Repositories\Contracts\ClientRepositoryInterface;
use App\Repositories\Contracts\MaterialTypeRepositoryInterface;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class OrderController extends Controller
{
    public function __construct(
        private readonly OrderService $orderService,
        private readonly ClientRepositoryInterface $clientRepository,
    ) {}

    public function index(): Response
    {
        $this->authorize('viewAny', \App\Models\Order::class);

        $orders = $this->orderService->getAllOrders(
            filters: request()->only(['status', 'client_id', 'date_from', 'date_to', 'search']),
            perPage: 25
        );

        $clients = $this->clientRepository->getAll();

        return Inertia::render('Orders/Index', [
            'orders' => $orders,
            'clients' => $clients,
            'filters' => request()->only(['status', 'client_id', 'date_from', 'date_to', 'search']),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', \App\Models\Order::class);

        $clients = $this->clientRepository->getAll();

        return Inertia::render('Orders/Create', [
            'clients' => $clients,
        ]);
    }

    public function store(StoreOrderRequest $request): RedirectResponse
    {
        $this->authorize('create', \App\Models\Order::class);

        $this->orderService->createOrder($request->validated());

        return redirect()->route('orders.index')
            ->with('success', 'Order berhasil dibuat.');
    }

    public function show(int $id): Response
    {
        $order = $this->orderService->getOrderById($id);

        $this->authorize('view', $order);

        return Inertia::render('Orders/Show', [
            'order' => $order,
        ]);
    }

    public function edit(int $id): Response
    {
        $order = $this->orderService->getOrderById($id);

        $this->authorize('update', $order);

        $clients = $this->clientRepository->getAll();

        return Inertia::render('Orders/Edit', [
            'order' => $order,
            'clients' => $clients,
        ]);
    }

    public function update(UpdateOrderRequest $request, int $id): RedirectResponse
    {
        $order = $this->orderService->getOrderById($id);

        $this->authorize('update', $order);

        $this->orderService->updateOrder($id, $request->validated());

        return redirect()->route('orders.show', $id)
            ->with('success', 'Order berhasil diupdate.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $order = $this->orderService->getOrderById($id);

        $this->authorize('delete', $order);

        $this->orderService->deleteOrder($id);

        return redirect()->route('orders.index')
            ->with('success', 'Order berhasil dihapus.');
    }
}

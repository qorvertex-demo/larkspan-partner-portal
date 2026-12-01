<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\OrderServiceClient;
use App\Support\OrderPayload;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use InvalidArgumentException;
use RuntimeException;

class OrderController extends Controller
{
    public function __construct(private readonly OrderServiceClient $orders)
    {
    }

    public function index(Request $request): View
    {
        $orders = Order::forPartner($request->user())->with('lines')->paginate(25);

        return view('orders.index', ['orders' => $orders]);
    }

    public function store(Request $request): RedirectResponse
    {
        try {
            $payload = OrderPayload::fromBasket($request->user()->customer_no, (array) $request->input('basket', []));
            $order = $this->orders->place($payload);
        } catch (InvalidArgumentException | RuntimeException $e) {
            return back()->withInput()->withErrors(['basket' => $e->getMessage()]);
        }

        return redirect()->route('orders.index')
            ->with('status', "Order {$order['orderNumber']} placed.");
    }

    public function cancel(Request $request, string $orderNumber): RedirectResponse
    {
        Order::forPartner($request->user())->where('order_number', $orderNumber)->firstOrFail();

        return $this->orders->cancel($orderNumber)
            ? back()->with('status', "Order {$orderNumber} cancelled.")
            : back()->withErrors(['order' => "Order {$orderNumber} is already paid and can no longer be cancelled."]);
    }
}

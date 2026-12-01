<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        return view('orders.index', [
            'orders' => $request->user()
                ->orders()
                ->withCount('items')
                ->latest()
                ->paginate(10),
        ]);
    }

    public function show(Request $request, Order $order): View
    {
        $customerOrder = $request->user()
            ->orders()
            ->with('items')
            ->findOrFail($order->id);

        return view('orders.show', [
            'order' => $customerOrder,
        ]);
    }
}

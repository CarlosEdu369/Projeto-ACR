<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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

    public function cancel(Request $request, Order $order): RedirectResponse
    {
        $wasCancelled = DB::transaction(function () use ($request, $order): bool {
            $customerOrder = $request->user()
                ->orders()
                ->whereKey($order->getKey())
                ->lockForUpdate()
                ->with('items')
                ->firstOrFail();

            if ($customerOrder->status !== OrderStatus::Pending) {
                return false;
            }

            $stockToRestore = $customerOrder->items
                ->whereNotNull('product_id')
                ->groupBy('product_id')
                ->map(fn ($items): int => (int) $items->sum('quantity'));

            $products = Product::query()
                ->whereKey($stockToRestore->keys())
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($stockToRestore as $productId => $quantity) {
                $product = $products->get($productId);

                if ($product !== null) {
                    $product->increment('stock', $quantity);
                }
            }

            $customerOrder->status = OrderStatus::Cancelled;
            $customerOrder->save();

            return true;
        });

        if (! $wasCancelled) {
            return redirect()->route('orders.show', $order)
                ->with('error', 'Só podes cancelar encomendas que ainda estejam pendentes.');
        }

        return redirect()->route('orders.show', $order)
            ->with('success', 'A encomenda foi cancelada e o stock foi reposto.');
    }
}

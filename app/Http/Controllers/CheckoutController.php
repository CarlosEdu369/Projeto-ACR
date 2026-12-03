<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    public function create(Request $request, CartService $cart): View|RedirectResponse
    {
        $contents = $cart->contents();

        if ($contents['items']->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'O carrinho está vazio.');
        }

        if ($contents['items']->contains(fn (array $item): bool => ! $item['available'])) {
            return redirect()->route('cart.index')->with('error', 'Atualize as quantidades dos produtos indisponíveis antes de continuar.');
        }

        return view('checkout.create', [
            ...$contents,
            'customer' => $request->user(),
        ]);
    }

    public function store(Request $request, CartService $cart): RedirectResponse
    {
        $shippingDetails = $request->validate([
            'shipping_name' => ['required', 'string', 'max:255'],
            'shipping_email' => ['required', 'email', 'max:255'],
            'shipping_phone' => ['required', 'string', 'regex:/^(?:(?:\+|00)351)?[29][0-9]{8}$/'],
            'shipping_address' => ['required', 'string', 'max:255'],
            'shipping_postal_code' => ['required', 'string', 'regex:/^[0-9]{4}-[0-9]{3}$/'],
            'shipping_city' => ['required', 'string', 'max:100'],
        ]);

        $quantities = $cart->quantities();

        if ($quantities === []) {
            return redirect()->route('cart.index')->with('error', 'O carrinho está vazio.');
        }

        $order = DB::transaction(function () use ($cart, $quantities, $request, $shippingDetails): Order {
            $products = Product::query()
                ->whereKey(array_keys($quantities))
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            if ($products->count() !== count($quantities)) {
                throw ValidationException::withMessages([
                    'cart' => 'Um dos produtos do carrinho já não está disponível.',
                ]);
            }

            $totalCents = 0;
            $orderItems = [];

            foreach ($quantities as $productId => $quantity) {
                $product = $products->get($productId);

                if (! $product->is_active || $quantity > $product->stock) {
                    throw ValidationException::withMessages([
                        'cart' => 'O stock de '.$product->name.' foi alterado. Atualize o carrinho para continuar.',
                    ]);
                }

                $unitPriceCents = $cart->priceToCents((string) $product->price);
                $lineTotalCents = $unitPriceCents * $quantity;
                $totalCents += $lineTotalCents;

                $orderItems[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'image_url' => $product->image_url,
                    'unit_price' => $cart->formatCents($unitPriceCents),
                    'quantity' => $quantity,
                    'line_total' => $cart->formatCents($lineTotalCents),
                ];
            }

            $order = Order::query()->create([
                'user_id' => $request->user()->getAuthIdentifier(),
                'status' => OrderStatus::Pending,
                'total' => $cart->formatCents($totalCents),
                ...$shippingDetails,
            ]);

            $order->items()->createMany($orderItems);

            foreach ($quantities as $productId => $quantity) {
                $products->get($productId)->decrement('stock', $quantity);
            }

            return $order;
        });

        $cart->clear();

        return redirect()->route('orders.show', $order)->with('success', 'A encomenda foi registada e aguarda confirmação da loja.');
    }
}

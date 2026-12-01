<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

class CartService
{
    /**
     * @return array{
     *     items: Collection<int, array{product: Product, quantity: int, line_total: string, available: bool}>,
     *     total: string,
     *     total_cents: int
     * }
     */
    public function contents(): array
    {
        $quantities = $this->quantities();
        $products = Product::query()
            ->whereKey(array_keys($quantities))
            ->get()
            ->keyBy('id');

        $quantities = array_filter(
            $quantities,
            fn (int $quantity, int $productId): bool => $products->has($productId),
            ARRAY_FILTER_USE_BOTH,
        );

        session()->put('cart', $quantities);

        $items = collect($quantities)->map(function (int $quantity, int $productId) use ($products): array {
            $product = $products->get($productId);
            $lineTotalCents = $this->priceToCents((string) $product->price) * $quantity;

            return [
                'product' => $product,
                'quantity' => $quantity,
                'line_total' => $this->formatCents($lineTotalCents),
                'available' => $product->is_active && $quantity <= $product->stock,
            ];
        });

        $totalCents = $items->sum(fn (array $item): int => $this->priceToCents($item['line_total']));

        return [
            'items' => $items,
            'total' => $this->formatCents($totalCents),
            'total_cents' => $totalCents,
        ];
    }

    /** @return array<int, int> */
    public function quantities(): array
    {
        $storedCart = session()->get('cart', []);

        if (! is_array($storedCart)) {
            return [];
        }

        $quantities = [];

        foreach ($storedCart as $productId => $quantity) {
            $validatedProductId = filter_var($productId, FILTER_VALIDATE_INT);
            $validatedQuantity = filter_var($quantity, FILTER_VALIDATE_INT);

            if ($validatedProductId === false || $validatedProductId < 1 || $validatedQuantity === false || $validatedQuantity < 1 || $validatedQuantity > 99) {
                continue;
            }

            $quantities[$validatedProductId] = $validatedQuantity;
        }

        return $quantities;
    }

    public function add(Product $product, int $quantity): void
    {
        if (! $product->is_active || $product->stock < 1) {
            throw ValidationException::withMessages([
                'quantity' => 'Este produto não está disponível para compra.',
            ]);
        }

        $quantities = $this->quantities();
        $updatedQuantity = ($quantities[$product->id] ?? 0) + $quantity;

        if ($updatedQuantity > $product->stock || $updatedQuantity > 99) {
            throw ValidationException::withMessages([
                'quantity' => 'A quantidade pedida excede o stock disponível.',
            ]);
        }

        $quantities[$product->id] = $updatedQuantity;
        session()->put('cart', $quantities);
    }

    public function update(Product $product, int $quantity): void
    {
        if (! $product->is_active || $quantity > $product->stock) {
            throw ValidationException::withMessages([
                'quantity' => 'A quantidade pedida excede o stock disponível.',
            ]);
        }

        $quantities = $this->quantities();

        if (! array_key_exists($product->id, $quantities)) {
            throw ValidationException::withMessages([
                'quantity' => 'Este produto já não está no carrinho.',
            ]);
        }

        $quantities[$product->id] = $quantity;
        session()->put('cart', $quantities);
    }

    public function remove(Product $product): void
    {
        $quantities = $this->quantities();
        unset($quantities[$product->id]);

        session()->put('cart', $quantities);
    }

    public function clear(): void
    {
        session()->forget('cart');
    }

    public function priceToCents(string $price): int
    {
        [$whole, $fraction] = array_pad(explode('.', $price, 2), 2, '00');

        return ((int) $whole * 100) + (int) str_pad(substr($fraction, 0, 2), 2, '0');
    }

    public function formatCents(int $cents): string
    {
        return intdiv($cents, 100).'.'.str_pad((string) ($cents % 100), 2, '0', STR_PAD_LEFT);
    }
}

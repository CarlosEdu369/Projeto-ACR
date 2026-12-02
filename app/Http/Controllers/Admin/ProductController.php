<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ProductController extends Controller
{
    public function index(): View
    {
        return view('admin.products.index', [
            'products' => Product::query()
                ->with('category:id,name')
                ->latest()
                ->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('admin.products.create', [
            'categories' => Category::query()->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $attributes = $request->validate([
            'category_id' => ['required', 'integer', Rule::exists('categories', 'id')],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
            'stock' => ['required', 'integer', 'min:0'],
            'image_url' => ['nullable', 'url:http,https', 'max:255'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $attributes['slug'] = $this->uniqueSlug($attributes['name']);
        $attributes['is_active'] = $request->boolean('is_active');
        $attributes['is_featured'] = $request->boolean('is_featured');

        if ($request->hasFile('image')) {
            $attributes['image_path'] = $this->storeImage($request->file('image'));
            $attributes['image_url'] = null;
        }

        Product::create($attributes);

        return redirect()->route('admin.products.index')->with('success', 'Produto criado com sucesso.');
    }

    public function edit(Product $product): View
    {
        return view('admin.products.edit', [
            'product' => $product,
            'categories' => Category::query()->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $attributes = $request->validate([
            'category_id' => ['required', 'integer', Rule::exists('categories', 'id')],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
            'stock' => ['required', 'integer', 'min:0'],
            'image_url' => ['nullable', 'url:http,https', 'max:255'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $attributes['slug'] = $this->uniqueSlug($attributes['name'], $product);
        $attributes['is_active'] = $request->boolean('is_active');
        $attributes['is_featured'] = $request->boolean('is_featured');

        $previousImagePath = $product->image_path;

        if ($request->hasFile('image')) {
            $attributes['image_path'] = $this->storeImage($request->file('image'));
            $attributes['image_url'] = null;
        } elseif ($attributes['image_url'] !== $product->image_url) {
            $attributes['image_path'] = null;
        }

        $product->update($attributes);

        if ($previousImagePath !== null && $previousImagePath !== $product->image_path) {
            $previousImageUrl = Storage::disk('public')->url($previousImagePath);

            if (! $product->orderItems()->where('image_url', $previousImageUrl)->exists()) {
                Storage::disk('public')->delete($previousImagePath);
            }
        }

        return redirect()->route('admin.products.index')->with('success', 'Produto atualizado com sucesso.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $imagePath = $product->image_path;
        $imageUrl = $product->image_url;

        $product->delete();

        if ($imagePath !== null && ! OrderItem::query()->where('image_url', $imageUrl)->exists()) {
            Storage::disk('public')->delete($imagePath);
        }

        return redirect()->route('admin.products.index')->with('success', 'Produto apagado com sucesso.');
    }

    private function uniqueSlug(string $name, ?Product $product = null): string
    {
        $baseSlug = Str::slug($name) ?: 'produto';
        $slug = $baseSlug;
        $suffix = 2;

        while (Product::query()
            ->where('slug', $slug)
            ->when($product, fn (Builder $query) => $query->where('id', '!=', $product->getKey()))
            ->exists()) {
            $slug = $baseSlug.'-'.$suffix;
            $suffix++;
        }

        return $slug;
    }

    private function storeImage(UploadedFile $image): string
    {
        $imagePath = $image->storePublicly('products', 'public');

        if ($imagePath === false) {
            throw ValidationException::withMessages([
                'image' => 'Não foi possível guardar a imagem. Tente novamente.',
            ]);
        }

        return $imagePath;
    }
}

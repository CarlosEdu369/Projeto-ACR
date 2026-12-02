@php($isEditing = $product !== null)

<form method="POST" enctype="multipart/form-data" action="{{ $isEditing ? route('admin.products.update', $product) : route('admin.products.store') }}" class="mt-7 grid gap-5 rounded-3xl border border-[#e6e3db] bg-white/80 p-5 sm:grid-cols-2 sm:p-8">
    @csrf
    @if ($isEditing)
        @method('PUT')
    @endif

    <label class="grid gap-2 text-sm font-medium sm:col-span-2">Nome do produto
        <input type="text" name="name" value="{{ old('name', $product?->name) }}" required maxlength="255" class="rounded-xl border border-[#e2dfd6] bg-white px-4 py-3 font-normal outline-none focus:border-[#68705f] focus:ring-2 focus:ring-[#68705f]/15">
        @error('name')<span class="text-xs font-normal text-red-700">{{ $message }}</span>@enderror
    </label>

    <label class="grid gap-2 text-sm font-medium sm:col-span-2">Categoria
        <select name="category_id" required class="rounded-xl border border-[#e2dfd6] bg-white px-4 py-3 font-normal outline-none focus:border-[#68705f]">
            <option value="">Selecionar categoria</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((string) old('category_id', $product?->category_id) === (string) $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
        @error('category_id')<span class="text-xs font-normal text-red-700">{{ $message }}</span>@enderror
    </label>

    <label class="grid gap-2 text-sm font-medium">Preço (€)
        <input type="number" name="price" value="{{ old('price', $product?->price) }}" required min="0" max="99999999.99" step="0.01" class="rounded-xl border border-[#e2dfd6] bg-white px-4 py-3 font-normal outline-none focus:border-[#68705f] focus:ring-2 focus:ring-[#68705f]/15">
        @error('price')<span class="text-xs font-normal text-red-700">{{ $message }}</span>@enderror
    </label>

    <label class="grid gap-2 text-sm font-medium">Stock
        <input type="number" name="stock" value="{{ old('stock', $product?->stock ?? 0) }}" required min="0" step="1" class="rounded-xl border border-[#e2dfd6] bg-white px-4 py-3 font-normal outline-none focus:border-[#68705f] focus:ring-2 focus:ring-[#68705f]/15">
        @error('stock')<span class="text-xs font-normal text-red-700">{{ $message }}</span>@enderror
    </label>

    <label class="grid gap-2 text-sm font-medium sm:col-span-2">URL da imagem <span class="font-normal text-[#85877e]">(opcional)</span>
        <input type="url" name="image_url" value="{{ old('image_url', $product?->image_url) }}" maxlength="255" placeholder="https://..." class="rounded-xl border border-[#e2dfd6] bg-white px-4 py-3 font-normal outline-none focus:border-[#68705f] focus:ring-2 focus:ring-[#68705f]/15">
        @error('image_url')<span class="text-xs font-normal text-red-700">{{ $message }}</span>@enderror
    </label>

    <label class="grid gap-2 text-sm font-medium sm:col-span-2">Carregar imagem <span class="font-normal text-[#85877e]">(JPG, PNG ou WebP; máximo 2 MB)</span>
        <input type="file" name="image" accept="image/jpeg,image/png,image/webp" class="rounded-xl border border-[#e2dfd6] bg-white px-4 py-3 font-normal file:mr-4 file:rounded-full file:border-0 file:bg-[#e9e7df] file:px-4 file:py-2 file:text-sm">
        @error('image')<span class="text-xs font-normal text-red-700">{{ $message }}</span>@enderror
    </label>
    @if ($product?->image_url)
        <div class="sm:col-span-2">
            <p class="mb-2 text-sm font-medium">Imagem atual</p>
            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="h-36 w-36 rounded-xl object-cover">
        </div>
    @endif

    <label class="grid gap-2 text-sm font-medium sm:col-span-2">Descrição
        <textarea name="description" rows="5" class="rounded-xl border border-[#e2dfd6] bg-white px-4 py-3 font-normal outline-none focus:border-[#68705f] focus:ring-2 focus:ring-[#68705f]/15">{{ old('description', $product?->description) }}</textarea>
        @error('description')<span class="text-xs font-normal text-red-700">{{ $message }}</span>@enderror
    </label>

    <label class="flex items-center gap-3 text-sm"><input type="hidden" name="is_active" value="0"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product?->is_active ?? true)) class="size-4 accent-[#303c32]"> Produto ativo no catálogo</label>
    <label class="flex items-center gap-3 text-sm"><input type="hidden" name="is_featured" value="0"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $product?->is_featured ?? false)) class="size-4 accent-[#303c32]"> Destacar na página inicial</label>

    <div class="flex flex-wrap gap-3 pt-2 sm:col-span-2">
        <button type="submit" class="rounded-full bg-[#303c32] px-6 py-3 text-sm font-medium text-white transition hover:bg-[#465542]">{{ $isEditing ? 'Guardar alterações' : 'Criar produto' }}</button>
        <a href="{{ route('admin.products.index') }}" class="rounded-full border border-[#d8d5cc] px-6 py-3 text-sm transition hover:bg-[#f7f5f0]">Cancelar</a>
    </div>
</form>

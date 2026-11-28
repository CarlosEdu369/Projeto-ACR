<article class="group">
    <a href="{{ route('products.show', $product) }}" class="block">
        <div class="relative aspect-[4/3] overflow-hidden rounded-2xl bg-[#e9e7df]">
            @if ($product->image_url)
                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" loading="lazy" class="h-full w-full object-cover transition duration-500 group-hover:scale-[1.04]">
            @else
                <div class="flex h-full items-center justify-center bg-[radial-gradient(ellipse_at_65%_35%,#d5d0c1_0,#e9e7df_68%)]">
                    <span aria-hidden="true" class="font-serif text-6xl text-[#a7a394]/60">{{ mb_substr($product->category->name, 0, 1) }}</span>
                </div>
            @endif
            @if ($product->is_featured)
                <span class="absolute left-3 top-3 rounded-full bg-white/90 px-3 py-1 text-[10px] font-semibold uppercase tracking-wider">Destaque</span>
            @endif
        </div>
        <div class="flex items-start justify-between gap-3 pt-4">
            <div>
                <p class="text-[10px] uppercase tracking-[0.18em] text-[#85877e]">{{ $product->category->name }}</p>
                <h3 class="mt-1 font-medium transition group-hover:text-[#66715e]">{{ $product->name }}</h3>
            </div>
            <p class="shrink-0 text-sm font-medium">{{ number_format((float) $product->price, 2, ',', '.') }} €</p>
        </div>
    </a>
</article>

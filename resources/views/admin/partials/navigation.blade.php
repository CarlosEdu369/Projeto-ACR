<nav aria-label="Navegação de administração" class="mb-8 flex flex-wrap gap-3 text-sm">
    <a href="{{ route('admin.dashboard') }}" class="rounded-full border border-[#d8d5cc] px-4 py-2 transition hover:bg-white">Resumo</a>
    <a href="{{ route('admin.products.index') }}" class="rounded-full border border-[#d8d5cc] px-4 py-2 transition hover:bg-white">Produtos</a>
    <a href="{{ route('admin.categories.index') }}" class="rounded-full border border-[#d8d5cc] px-4 py-2 transition hover:bg-white">Categorias</a>
</nav>

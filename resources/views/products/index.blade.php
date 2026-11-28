@extends('layouts.store')

@section('title', 'Mobiliário intemporal — Casa Forma')

@section('content')
    <section class="relative isolate overflow-hidden bg-[#e8e6dc]">
        <div class="absolute inset-0 -z-10 bg-gradient-to-r from-[#e8e6dc] via-[#e8e6dc]/95 to-[#e8e6dc]/20"></div>
        <div class="mx-auto grid min-h-[440px] max-w-7xl items-center gap-10 px-5 py-16 sm:px-8 lg:grid-cols-[1.05fr_0.95fr] lg:py-20">
            <div class="max-w-xl">
                <p class="text-xs font-semibold uppercase tracking-[0.24em] text-[#68705f]">A casa, ao seu ritmo</p>
                <h1 class="mt-5 font-serif text-5xl leading-[1.05] tracking-tight sm:text-6xl">Espaços que<br>sabem a casa.</h1>
                <p class="mt-6 max-w-md text-base leading-7 text-[#62655b]">Peças simples, materiais naturais e conforto para todos os dias. Descubra a coleção Casa Forma.</p>
                <a href="#colecao" class="mt-8 inline-flex rounded-full bg-[#303c32] px-6 py-3 text-sm font-medium text-white transition hover:bg-[#465542]">Ver coleção <span aria-hidden="true" class="ml-3">↓</span></a>
            </div>
            <div class="hidden h-[330px] overflow-hidden rounded-[45%_45%_8px_8px] bg-[#d4d0c3] lg:block">
                <img src="https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=1200&q=85" alt="Sala tranquila com mobiliário em tons naturais" class="h-full w-full object-cover">
            </div>
        </div>
    </section>

    @if ($featuredProducts->isNotEmpty())
        <section class="mx-auto max-w-7xl px-5 pt-14 sm:px-8">
            <div class="mb-6 flex items-end justify-between gap-4">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#777b70]">Escolhas da casa</p>
                    <h2 class="mt-2 font-serif text-3xl">Peças em destaque</h2>
                </div>
                <a href="#colecao" class="hidden text-sm underline underline-offset-4 sm:inline">Ver tudo</a>
            </div>
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($featuredProducts as $product)
                    @include('products.partials.card', ['product' => $product])
                @endforeach
            </div>
        </section>
    @endif

    <section id="colecao" class="mx-auto max-w-7xl px-5 pt-16 sm:px-8">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#777b70]">Encontre a sua peça</p>
                <h2 class="mt-2 font-serif text-3xl">A coleção</h2>
            </div>
            <p class="text-sm text-[#777b70]">{{ $products->total() }} {{ $products->total() === 1 ? 'peça' : 'peças' }}</p>
        </div>

        <form action="{{ route('products.index') }}#colecao" method="GET" class="mt-7 grid gap-3 rounded-2xl border border-[#e6e3db] bg-white/70 p-4 sm:grid-cols-2 lg:grid-cols-[1.5fr_1fr_1fr_auto] lg:items-end">
            <label class="grid gap-2 text-xs font-medium text-[#62655b]">Pesquisar
                <input type="search" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Ex.: mesa de jantar" class="rounded-xl border border-[#e5e2d9] bg-white px-4 py-3 text-sm text-[#252820] outline-none transition placeholder:text-[#a1a197] focus:border-[#68705f] focus:ring-2 focus:ring-[#68705f]/15">
            </label>
            <label class="grid gap-2 text-xs font-medium text-[#62655b]">Categoria
                <select name="category" class="rounded-xl border border-[#e5e2d9] bg-white px-4 py-3 text-sm text-[#252820] outline-none focus:border-[#68705f]">
                    <option value="">Todas as categorias</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->slug }}" @selected(($filters['category'] ?? '') === $category->slug)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </label>
            <label class="grid gap-2 text-xs font-medium text-[#62655b]">Ordenar por
                <select name="sort" class="rounded-xl border border-[#e5e2d9] bg-white px-4 py-3 text-sm text-[#252820] outline-none focus:border-[#68705f]">
                    <option value="newest" @selected(($filters['sort'] ?? 'newest') === 'newest')>Mais recentes</option>
                    <option value="price_asc" @selected(($filters['sort'] ?? '') === 'price_asc')>Preço: crescente</option>
                    <option value="price_desc" @selected(($filters['sort'] ?? '') === 'price_desc')>Preço: decrescente</option>
                    <option value="name" @selected(($filters['sort'] ?? '') === 'name')>Nome</option>
                </select>
            </label>
            <button type="submit" class="rounded-xl bg-[#303c32] px-6 py-3 text-sm font-medium text-white transition hover:bg-[#465542]">Aplicar</button>
        </form>

        @if ($products->isNotEmpty())
            <div class="mt-7 grid gap-x-5 gap-y-9 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                @foreach ($products as $product)
                    @include('products.partials.card', ['product' => $product])
                @endforeach
            </div>
            <div class="mt-10">{{ $products->links() }}</div>
        @else
            <div class="mt-7 rounded-2xl border border-dashed border-[#d8d5cc] px-6 py-16 text-center">
                <p class="font-serif text-2xl">Ainda não encontrámos essa peça.</p>
                <p class="mt-2 text-sm text-[#777b70]">Experimente alterar a pesquisa ou escolher outra categoria.</p>
                <a href="{{ route('products.index') }}#colecao" class="mt-5 inline-block text-sm font-medium underline underline-offset-4">Limpar filtros</a>
            </div>
        @endif
    </section>

    <section class="mx-auto mt-20 max-w-7xl px-5 sm:px-8">
        <div class="grid gap-8 rounded-3xl bg-[#e9e7df] p-8 sm:grid-cols-3 sm:p-10">
            <div><span class="text-xl">✳</span><h3 class="mt-3 font-medium">Materiais honestos</h3><p class="mt-2 text-sm leading-6 text-[#6f7268]">Texturas naturais escolhidas para envelhecer com beleza.</p></div>
            <div><span class="text-xl">⌂</span><h3 class="mt-3 font-medium">Feito para viver</h3><p class="mt-2 text-sm leading-6 text-[#6f7268]">Conforto e função em cada detalhe do quotidiano.</p></div>
            <div><span class="text-xl">↗</span><h3 class="mt-3 font-medium">Entrega cuidada</h3><p class="mt-2 text-sm leading-6 text-[#6f7268]">A sua nova peça chega a casa com todo o cuidado.</p></div>
        </div>
    </section>
@endsection

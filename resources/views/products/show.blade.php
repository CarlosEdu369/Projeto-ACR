@extends('layouts.store')

@section('title', $product->name.' — Casa Forma')

@section('content')
    <div class="mx-auto max-w-7xl px-5 py-8 sm:px-8">
        <nav aria-label="Navegação estrutural" class="text-xs text-[#777b70]">
            <a href="{{ route('products.index') }}" class="hover:underline">Início</a>
            <span class="px-2">/</span>
            <a href="{{ route('products.index', ['category' => $product->category->slug]) }}" class="hover:underline">{{ $product->category->name }}</a>
            <span class="px-2">/</span>
            <span class="text-[#252820]">{{ $product->name }}</span>
        </nav>

        <div class="mt-8 grid gap-10 lg:grid-cols-2 lg:gap-16">
            <div class="flex min-h-[360px] items-center justify-center overflow-hidden rounded-3xl bg-[#e9e7df] sm:min-h-[560px]">
                @if ($product->image_url)
                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="h-full max-h-[680px] w-full object-cover">
                @else
                    <span aria-hidden="true" class="font-serif text-8xl text-[#a7a394]/60">{{ mb_substr($product->category->name, 0, 1) }}</span>
                @endif
            </div>
            <div class="flex flex-col justify-center py-4">
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#777b70]">{{ $product->category->name }}</p>
                <h1 class="mt-4 font-serif text-4xl leading-tight sm:text-5xl">{{ $product->name }}</h1>
                <p class="mt-5 text-2xl font-medium">{{ number_format((float) $product->price, 2, ',', '.') }} €</p>
                <div class="mt-7 h-px bg-[#e4e1d8]"></div>
                <div class="mt-7 space-y-4 text-sm leading-7 text-[#62655b]">
                    <p>{{ $product->description ?: 'Uma peça pensada para trazer conforto e personalidade à sua casa.' }}</p>
                    <p>{{ $product->stock > 0 ? 'Disponível para entrega.' : 'De momento, indisponível.' }}</p>
                </div>
                <form method="POST" action="{{ route('cart.store', $product) }}" class="mt-8 flex flex-wrap items-end gap-3">
                    @csrf
                    <label class="grid gap-2 text-xs font-medium text-[#62655b]">Quantidade
                        <input type="number" name="quantity" value="{{ old('quantity', 1) }}" min="1" max="99" required @disabled($product->stock < 1) class="w-24 rounded-xl border border-[#e2dfd6] bg-white px-3 py-3 text-sm text-[#252820] outline-none focus:border-[#68705f] disabled:cursor-not-allowed disabled:bg-[#efede7]">
                    </label>
                    <button type="submit" @disabled($product->stock < 1) class="rounded-full bg-[#303c32] px-7 py-3.5 text-sm font-medium text-white transition hover:bg-[#465542] disabled:cursor-not-allowed disabled:bg-[#a2a49b]">{{ $product->stock > 0 ? 'Adicionar ao carrinho' : 'Indisponível' }}</button>
                </form>
                @error('quantity')
                    <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
                @enderror
                <p class="mt-3 text-xs text-[#85877e]">{{ $product->stock > 0 ? 'Em stock: '.$product->stock.' unidades' : 'Volte em breve para verificar disponibilidade.' }}</p>
                <a href="{{ route('products.index') }}#colecao" class="mt-8 text-sm underline underline-offset-4">← Voltar à coleção</a>
            </div>
        </div>
    </div>
@endsection

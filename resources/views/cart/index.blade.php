@extends('layouts.store')

@section('title', 'Carrinho — Casa Forma')

@section('content')
    <section class="mx-auto max-w-6xl px-5 py-12 sm:px-8">
        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#777b70]">A sua seleção</p>
        <h1 class="mt-2 font-serif text-4xl">Carrinho</h1>
        @error('quantity')
            <p role="alert" class="mt-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-900">{{ $message }}</p>
        @enderror
        @error('cart')
            <p role="alert" class="mt-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-900">{{ $message }}</p>
        @enderror

        @if ($items->isEmpty())
            <div class="mt-8 rounded-3xl border border-dashed border-[#d8d5cc] px-6 py-16 text-center">
                <p class="font-serif text-2xl">O carrinho está vazio.</p>
                <a href="{{ route('products.index') }}#colecao" class="mt-5 inline-flex rounded-full bg-[#303c32] px-5 py-3 text-sm font-medium text-white">Explorar coleção</a>
            </div>
        @else
            <div class="mt-8 grid gap-8 lg:grid-cols-[1fr_320px]">
                <div class="divide-y divide-[#e6e3db] rounded-2xl border border-[#e6e3db] bg-white/80 px-5 sm:px-7">
                    @foreach ($items as $item)
                        @php($product = $item['product'])
                        <article class="flex flex-col gap-4 py-5 sm:flex-row sm:items-center">
                            <a href="{{ route('products.show', $product) }}" class="h-24 w-full shrink-0 overflow-hidden rounded-xl bg-[#e9e7df] sm:w-28">
                                @if ($product->image_url)
                                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="h-full w-full object-cover">
                                @else
                                    <span class="flex h-full items-center justify-center font-serif text-3xl text-[#a7a394]">{{ mb_substr($product->name, 0, 1) }}</span>
                                @endif
                            </a>
                            <div class="min-w-0 flex-1">
                                <a href="{{ route('products.show', $product) }}" class="font-medium hover:underline">{{ $product->name }}</a>
                                <p class="mt-1 text-sm text-[#777b70]">{{ number_format((float) $product->price, 2, ',', '.') }} € / unidade</p>
                                @unless ($item['available'])
                                    <p class="mt-2 text-xs font-medium text-red-700">Stock insuficiente ou produto indisponível. Ajuste ou remova esta linha.</p>
                                @endunless
                            </div>
                            <div class="flex items-center justify-between gap-4 sm:justify-end">
                                @if ($item['available'])
                                    <form method="POST" action="{{ route('cart.update', $product) }}" class="flex items-center gap-2">
                                        @csrf
                                        @method('PUT')
                                        <label class="sr-only" for="quantity-{{ $product->id }}">Quantidade de {{ $product->name }}</label>
                                        <input id="quantity-{{ $product->id }}" type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" max="99" required class="w-20 rounded-lg border border-[#e2dfd6] px-2 py-2 text-sm">
                                        <button type="submit" class="text-xs underline underline-offset-4">Atualizar</button>
                                    </form>
                                @else
                                    <span class="text-sm text-[#777b70]">Qtd. {{ $item['quantity'] }}</span>
                                @endif
                                <p class="min-w-24 text-right text-sm font-medium">{{ number_format((float) $item['line_total'], 2, ',', '.') }} €</p>
                                <form method="POST" action="{{ route('cart.destroy', $product) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" aria-label="Remover {{ $product->name }}" class="text-sm text-red-700 underline underline-offset-4">Remover</button>
                                </form>
                            </div>
                        </article>
                    @endforeach
                </div>

                <aside class="h-fit rounded-2xl border border-[#e6e3db] bg-white/80 p-5 sm:p-6">
                    <h2 class="font-serif text-2xl">Resumo</h2>
                    <div class="mt-5 flex justify-between border-t border-[#e6e3db] pt-4 text-sm">
                        <span>Subtotal dos produtos</span>
                        <span class="font-semibold">{{ number_format((float) $total, 2, ',', '.') }} €</span>
                    </div>
                    @if ($items->every(fn (array $item): bool => $item['available']))
                        <a href="{{ route('checkout.create') }}" class="mt-5 block rounded-full bg-[#303c32] px-5 py-3 text-center text-sm font-medium text-white transition hover:bg-[#465542]">Continuar para entrega</a>
                    @endif
                    <form method="POST" action="{{ route('cart.clear') }}" class="mt-4 text-center">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-xs text-[#777b70] underline underline-offset-4">Esvaziar carrinho</button>
                    </form>
                </aside>
            </div>
        @endif
    </section>
@endsection

@extends('layouts.store')

@section('title', 'As minhas encomendas — Casa Forma')

@section('content')
    <section class="mx-auto max-w-5xl px-5 py-12 sm:px-8">
        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#777b70]">Área de cliente</p>
        <h1 class="mt-2 font-serif text-4xl">As minhas encomendas</h1>

        @if ($orders->isEmpty())
            <div class="mt-8 rounded-3xl border border-dashed border-[#d8d5cc] px-6 py-16 text-center">
                <p class="font-serif text-2xl">Ainda não tem encomendas.</p>
                <a href="{{ route('products.index') }}#colecao" class="mt-5 inline-flex rounded-full bg-[#303c32] px-5 py-3 text-sm font-medium text-white">Ver coleção</a>
            </div>
        @else
            <div class="mt-8 grid gap-4">
                @foreach ($orders as $order)
                    <a href="{{ route('orders.show', $order) }}" class="flex flex-col gap-3 rounded-2xl border border-[#e6e3db] bg-white/80 p-5 transition hover:bg-white sm:flex-row sm:items-center sm:justify-between sm:p-6">
                        <div>
                            <p class="font-medium">Encomenda #{{ $order->id }}</p>
                            <p class="mt-1 text-xs text-[#777b70]">{{ $order->created_at->format('d/m/Y H:i') }} · {{ $order->items_count }} {{ $order->items_count === 1 ? 'artigo' : 'artigos' }}</p>
                        </div>
                        <div class="flex items-center justify-between gap-5 sm:justify-end">
                            <span class="rounded-full px-3 py-1 text-xs font-medium {{ $order->status === \App\Enums\OrderStatus::Pending ? 'bg-amber-100 text-amber-900' : 'bg-stone-200 text-stone-700' }}">{{ $order->status === \App\Enums\OrderStatus::Pending ? 'Pendente' : 'Cancelada' }}</span>
                            <span class="font-semibold">{{ number_format((float) $order->total, 2, ',', '.') }} €</span>
                            <span aria-hidden="true">→</span>
                        </div>
                    </a>
                @endforeach
            </div>
            <div class="mt-7">{{ $orders->links() }}</div>
        @endif
    </section>
@endsection

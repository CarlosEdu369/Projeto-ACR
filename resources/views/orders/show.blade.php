@extends('layouts.store')

@section('title', 'Encomenda #'.$order->id.' — Casa Forma')

@section('content')
    <section class="mx-auto max-w-5xl px-5 py-12 sm:px-8">
        <a href="{{ route('orders.index') }}" class="text-sm underline underline-offset-4">← Voltar às encomendas</a>
        <div class="mt-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#777b70]">Detalhes da encomenda</p>
                <h1 class="mt-2 font-serif text-4xl">Encomenda #{{ $order->id }}</h1>
                <p class="mt-2 text-sm text-[#777b70]">Criada a {{ $order->created_at->format('d/m/Y H:i') }}</p>
            </div>
            <div class="flex flex-col items-start gap-3 sm:items-end">
                <span class="w-fit rounded-full px-4 py-2 text-xs font-medium {{ $order->status === \App\Enums\OrderStatus::Pending ? 'bg-amber-100 text-amber-900' : 'bg-stone-200 text-stone-700' }}">{{ $order->status === \App\Enums\OrderStatus::Pending ? 'Pendente de confirmação' : 'Cancelada' }}</span>
                @if ($order->status === \App\Enums\OrderStatus::Pending)
                    <form method="POST" action="{{ route('orders.cancel', $order) }}" onsubmit="return confirm('Tens a certeza de que queres cancelar esta encomenda?')">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="rounded-full border border-red-200 px-5 py-2.5 text-sm font-medium text-red-800 transition hover:bg-red-50">Cancelar encomenda</button>
                    </form>
                @endif
            </div>
        </div>

        <div class="mt-8 grid gap-6 lg:grid-cols-[1fr_320px]">
            <div class="rounded-2xl border border-[#e6e3db] bg-white/80 px-5 sm:px-7">
                @foreach ($order->items as $item)
                    <article class="flex gap-4 border-b border-[#e6e3db] py-5 last:border-0">
                        <div class="flex size-20 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-[#e9e7df]">
                            @if ($item->image_url)
                                <img src="{{ $item->image_url }}" alt="{{ $item->product_name }}" class="h-full w-full object-cover">
                            @else
                                <span aria-hidden="true" class="font-serif text-2xl text-[#a7a394]">{{ mb_substr($item->product_name, 0, 1) }}</span>
                            @endif
                        </div>
                        <div class="flex flex-1 items-center justify-between gap-4">
                            <div>
                                <p class="font-medium">{{ $item->product_name }}</p>
                                <p class="mt-1 text-sm text-[#777b70]">{{ $item->quantity }} × {{ number_format((float) $item->unit_price, 2, ',', '.') }} €</p>
                            </div>
                            <p class="shrink-0 text-sm font-medium">{{ number_format((float) $item->line_total, 2, ',', '.') }} €</p>
                        </div>
                    </article>
                @endforeach
                <div class="flex justify-between border-t border-[#e6e3db] py-5 text-sm font-semibold">
                    <span>Subtotal dos produtos</span><span>{{ number_format((float) $order->total, 2, ',', '.') }} €</span>
                </div>
            </div>

            <aside class="h-fit rounded-2xl border border-[#e6e3db] bg-white/80 p-5 sm:p-6">
                <h2 class="font-serif text-2xl">Entrega</h2>
                <p class="mt-4 text-sm font-medium">{{ $order->shipping_name }}</p>
                <p class="mt-2 text-sm leading-6 text-[#62655b]">{{ $order->shipping_address }}<br>{{ $order->shipping_postal_code }} {{ $order->shipping_city }}</p>
                <p class="mt-4 text-sm text-[#62655b]">{{ $order->shipping_phone }}<br>{{ $order->shipping_email }}</p>
                <p class="mt-5 border-t border-[#e6e3db] pt-4 text-xs leading-5 text-[#777b70]">A loja entrará em contacto para confirmar os custos e a data de entrega, bem como combinar o pagamento.</p>
            </aside>
        </div>
    </section>
@endsection

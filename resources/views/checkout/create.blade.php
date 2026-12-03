@extends('layouts.store')

@section('title', 'Finalizar encomenda — Casa Forma')

@section('content')
    <section class="mx-auto max-w-6xl px-5 py-12 sm:px-8">
        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#777b70]">Último passo</p>
        <h1 class="mt-2 font-serif text-4xl">Dados de entrega</h1>
        <p class="mt-3 max-w-2xl text-sm leading-6 text-[#777b70]">Ao confirmar, a encomenda fica registada e aguarda confirmação da loja. O subtotal apresentado corresponde aos produtos; os custos e a data de entrega, assim como o pagamento, serão combinados após essa confirmação.</p>
        @error('cart')
            <p role="alert" class="mt-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-900">{{ $message }}</p>
        @enderror

        <div class="mt-8 grid gap-8 lg:grid-cols-[1fr_320px]">
            <form method="POST" action="{{ route('checkout.store') }}" class="grid gap-5 rounded-3xl border border-[#e6e3db] bg-white/80 p-5 sm:grid-cols-2 sm:p-8">
                @csrf
                <label class="grid gap-2 text-sm font-medium">Nome completo
                    <input type="text" name="shipping_name" value="{{ old('shipping_name', $customer->name) }}" required maxlength="255" autocomplete="name" class="rounded-xl border border-[#e2dfd6] bg-white px-4 py-3 font-normal outline-none focus:border-[#68705f]">
                    @error('shipping_name')<span class="text-xs font-normal text-red-700">{{ $message }}</span>@enderror
                </label>
                <label class="grid gap-2 text-sm font-medium">Email
                    <input type="email" name="shipping_email" value="{{ old('shipping_email', $customer->email) }}" required maxlength="255" autocomplete="email" class="rounded-xl border border-[#e2dfd6] bg-white px-4 py-3 font-normal outline-none focus:border-[#68705f]">
                    @error('shipping_email')<span class="text-xs font-normal text-red-700">{{ $message }}</span>@enderror
                </label>
                <label class="grid gap-2 text-sm font-medium">Telefone
                    <input type="tel" name="shipping_phone" value="{{ old('shipping_phone') }}" required maxlength="14" pattern="(\+351|00351)?[29][0-9]{8}" inputmode="tel" autocomplete="tel" data-shipping-phone placeholder="912345678 ou +351912345678" title="Introduz um número português com 9 dígitos, opcionalmente precedido de +351." class="rounded-xl border border-[#e2dfd6] bg-white px-4 py-3 font-normal outline-none focus:border-[#68705f]">
                    @error('shipping_phone')<span class="text-xs font-normal text-red-700">{{ $message }}</span>@enderror
                </label>
                <label class="grid gap-2 text-sm font-medium sm:col-span-2">Morada
                    <input type="text" name="shipping_address" value="{{ old('shipping_address') }}" required maxlength="255" autocomplete="street-address" class="rounded-xl border border-[#e2dfd6] bg-white px-4 py-3 font-normal outline-none focus:border-[#68705f]">
                    @error('shipping_address')<span class="text-xs font-normal text-red-700">{{ $message }}</span>@enderror
                </label>
                <label class="grid gap-2 text-sm font-medium">Código postal
                    <input type="text" name="shipping_postal_code" value="{{ old('shipping_postal_code') }}" required maxlength="8" pattern="[0-9]{4}-[0-9]{3}" inputmode="numeric" autocomplete="postal-code" data-portuguese-postal-code placeholder="1000-001" title="Introduz o código postal no formato 1234-567." class="rounded-xl border border-[#e2dfd6] bg-white px-4 py-3 font-normal outline-none focus:border-[#68705f]">
                    @error('shipping_postal_code')<span class="text-xs font-normal text-red-700">{{ $message }}</span>@enderror
                </label>
                <label class="grid gap-2 text-sm font-medium">Localidade
                    <input type="text" name="shipping_city" value="{{ old('shipping_city') }}" required maxlength="100" autocomplete="address-level2" class="rounded-xl border border-[#e2dfd6] bg-white px-4 py-3 font-normal outline-none focus:border-[#68705f]">
                    @error('shipping_city')<span class="text-xs font-normal text-red-700">{{ $message }}</span>@enderror
                </label>
                <div class="flex flex-wrap gap-3 pt-2 sm:col-span-2">
                    <button type="submit" class="rounded-full bg-[#303c32] px-6 py-3 text-sm font-medium text-white transition hover:bg-[#465542]">Confirmar encomenda · {{ number_format((float) $total, 2, ',', '.') }} €</button>
                    <a href="{{ route('cart.index') }}" class="rounded-full border border-[#d8d5cc] px-6 py-3 text-sm">Voltar ao carrinho</a>
                </div>
            </form>

            <aside class="h-fit rounded-2xl border border-[#e6e3db] bg-white/80 p-5 sm:p-6">
                <h2 class="font-serif text-2xl">A sua encomenda</h2>
                <ul class="mt-5 grid gap-4">
                    @foreach ($items as $item)
                        <li class="flex justify-between gap-4 text-sm">
                            <span class="text-[#62655b]">{{ $item['product']->name }} × {{ $item['quantity'] }}</span>
                            <span class="shrink-0">{{ number_format((float) $item['line_total'], 2, ',', '.') }} €</span>
                        </li>
                    @endforeach
                </ul>
                <div class="mt-5 flex justify-between border-t border-[#e6e3db] pt-4 text-sm font-semibold">
                    <span>Subtotal dos produtos</span><span>{{ number_format((float) $total, 2, ',', '.') }} €</span>
                </div>
            </aside>
        </div>
    </section>
@endsection

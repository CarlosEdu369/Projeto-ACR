@extends('layouts.store')

@section('title', 'A minha conta — Casa Forma')

@section('content')
    <section class="mx-auto max-w-4xl px-5 py-14 sm:px-8">
        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#777b70]">Área de cliente</p>
        <h1 class="mt-3 font-serif text-4xl">A minha conta</h1>
        <div class="mt-8 rounded-3xl border border-[#e6e3db] bg-white/70 p-6 sm:p-8">
            <h2 class="font-serif text-2xl">Dados da conta</h2>
            <dl class="mt-6 grid gap-5 sm:grid-cols-2">
                <div>
                    <dt class="text-xs uppercase tracking-wider text-[#85877e]">Nome</dt>
                    <dd class="mt-1 text-sm font-medium">{{ $user->name }}</dd>
                </div>
                <div>
                    <dt class="text-xs uppercase tracking-wider text-[#85877e]">Email</dt>
                    <dd class="mt-1 text-sm font-medium">{{ $user->email }}</dd>
                </div>
            </dl>
        </div>
        <a href="{{ route('orders.index') }}" class="mt-6 inline-flex rounded-full bg-[#303c32] px-5 py-3 text-sm font-medium text-white transition hover:bg-[#465542]">Ver as minhas encomendas</a>
    </section>
@endsection

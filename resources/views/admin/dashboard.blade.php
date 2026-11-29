@extends('layouts.store')

@section('title', 'Administração — Casa Forma')

@section('content')
    <section class="mx-auto max-w-5xl px-5 py-14 sm:px-8">
        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#777b70]">Área reservada</p>
        <h1 class="mt-3 font-serif text-4xl">Administração</h1>
        <p class="mt-3 text-sm text-[#777b70]">Sessão iniciada como {{ $user->name }} ({{ $user->email }}).</p>
        <div class="mt-8 rounded-3xl bg-[#e9e7df] p-6 sm:p-8">
            <h2 class="font-serif text-2xl">Gestão da loja</h2>
            <p class="mt-2 max-w-2xl text-sm leading-6 text-[#62655b]">A autenticação de administradores está ativa. A gestão de produtos e categorias será acrescentada na próxima etapa.</p>
            <a href="{{ route('products.index') }}" class="mt-5 inline-flex rounded-full bg-[#303c32] px-5 py-3 text-sm font-medium text-white transition hover:bg-[#465542]">Ver catálogo</a>
        </div>
    </section>
@endsection

@extends('layouts.store')

@section('title', 'Administração — Casa Forma')

@section('content')
    <section class="mx-auto max-w-5xl px-5 py-14 sm:px-8">
        @include('admin.partials.navigation')
        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#777b70]">Área reservada</p>
        <h1 class="mt-3 font-serif text-4xl">Administração</h1>
        <p class="mt-3 text-sm text-[#777b70]">Sessão iniciada como {{ $user->name }} ({{ $user->email }}).</p>
        <div class="mt-8 grid gap-5 sm:grid-cols-2">
            <a href="{{ route('admin.products.index') }}" class="rounded-3xl bg-[#e9e7df] p-6 transition hover:bg-[#dedbd1] sm:p-8">
                <h2 class="font-serif text-2xl">Produtos</h2>
                <p class="mt-2 text-sm leading-6 text-[#62655b]">Criar, editar e remover produtos do catálogo.</p>
                <span class="mt-5 inline-block text-sm font-medium underline underline-offset-4">Gerir produtos →</span>
            </a>
            <a href="{{ route('admin.categories.index') }}" class="rounded-3xl bg-[#e9e7df] p-6 transition hover:bg-[#dedbd1] sm:p-8">
                <h2 class="font-serif text-2xl">Categorias</h2>
                <p class="mt-2 text-sm leading-6 text-[#62655b]">Organizar as categorias da loja.</p>
                <span class="mt-5 inline-block text-sm font-medium underline underline-offset-4">Gerir categorias →</span>
            </a>
        </div>
    </section>
@endsection

@extends('layouts.store')

@section('title', 'Editar produto — Casa Forma')

@section('content')
    <section class="mx-auto max-w-4xl px-5 py-12 sm:px-8">
        @include('admin.partials.navigation')
        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#777b70]">Catálogo</p>
        <h1 class="mt-2 font-serif text-4xl">Editar produto</h1>
        @include('admin.products.form', ['product' => $product, 'categories' => $categories])
    </section>
@endsection

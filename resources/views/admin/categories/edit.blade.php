@extends('layouts.store')

@section('title', 'Editar categoria — Casa Forma')

@section('content')
    <section class="mx-auto max-w-3xl px-5 py-12 sm:px-8">
        @include('admin.partials.navigation')
        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#777b70]">Catálogo</p>
        <h1 class="mt-2 font-serif text-4xl">Editar categoria</h1>
        @include('admin.categories.form', ['category' => $category])
    </section>
@endsection

@extends('layouts.store')

@section('title', 'Gerir categorias — Casa Forma')

@section('content')
    <section class="mx-auto max-w-6xl px-5 py-12 sm:px-8">
        @include('admin.partials.navigation')
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#777b70]">Administração</p>
                <h1 class="mt-2 font-serif text-4xl">Categorias</h1>
            </div>
            <a href="{{ route('admin.categories.create') }}" class="inline-flex justify-center rounded-full bg-[#303c32] px-5 py-3 text-sm font-medium text-white transition hover:bg-[#465542]">Adicionar categoria</a>
        </div>

        <div class="mt-8 overflow-x-auto rounded-2xl border border-[#e6e3db] bg-white/80">
            <table class="w-full min-w-[600px] text-left text-sm">
                <thead class="border-b border-[#e6e3db] bg-[#efede7] text-xs uppercase tracking-wider text-[#6e7167]">
                    <tr><th class="px-5 py-4">Categoria</th><th class="px-5 py-4">Produtos associados</th><th class="px-5 py-4 text-right">Ações</th></tr>
                </thead>
                <tbody class="divide-y divide-[#e6e3db]">
                    @forelse ($categories as $category)
                        <tr>
                            <td class="px-5 py-4"><p class="font-medium">{{ $category->name }}</p><p class="mt-1 text-xs text-[#85877e]">{{ $category->slug }}</p></td>
                            <td class="px-5 py-4">{{ $category->products_count }}</td>
                            <td class="px-5 py-4">
                                <div class="flex justify-end gap-3">
                                    <a href="{{ route('admin.categories.edit', $category) }}" class="font-medium underline underline-offset-4">Editar</a>
                                    <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Apagar esta categoria?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" @disabled($category->products_count > 0) class="font-medium text-red-700 underline underline-offset-4 disabled:cursor-not-allowed disabled:opacity-40">Apagar</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="px-5 py-12 text-center text-[#777b70]">Ainda não existem categorias.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-6">{{ $categories->links() }}</div>
    </section>
@endsection

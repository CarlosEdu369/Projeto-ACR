@extends('layouts.store')

@section('title', 'Gerir produtos — Casa Forma')

@section('content')
    <section class="mx-auto max-w-7xl px-5 py-12 sm:px-8">
        @include('admin.partials.navigation')
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#777b70]">Administração</p>
                <h1 class="mt-2 font-serif text-4xl">Produtos</h1>
            </div>
            <a href="{{ route('admin.products.create') }}" class="inline-flex justify-center rounded-full bg-[#303c32] px-5 py-3 text-sm font-medium text-white transition hover:bg-[#465542]">Adicionar produto</a>
        </div>

        <div class="mt-8 overflow-x-auto rounded-2xl border border-[#e6e3db] bg-white/80">
            <table class="w-full min-w-[760px] text-left text-sm">
                <thead class="border-b border-[#e6e3db] bg-[#efede7] text-xs uppercase tracking-wider text-[#6e7167]">
                    <tr><th class="px-5 py-4">Produto</th><th class="px-5 py-4">Categoria</th><th class="px-5 py-4">Preço</th><th class="px-5 py-4">Stock</th><th class="px-5 py-4">Estado</th><th class="px-5 py-4 text-right">Ações</th></tr>
                </thead>
                <tbody class="divide-y divide-[#e6e3db]">
                    @forelse ($products as $product)
                        <tr>
                            <td class="px-5 py-4 font-medium">{{ $product->name }}</td>
                            <td class="px-5 py-4 text-[#62655b]">{{ $product->category->name }}</td>
                            <td class="px-5 py-4">{{ number_format((float) $product->price, 2, ',', '.') }} €</td>
                            <td class="px-5 py-4">{{ $product->stock }}</td>
                            <td class="px-5 py-4"><span class="rounded-full px-3 py-1 text-xs {{ $product->is_active ? 'bg-emerald-100 text-emerald-900' : 'bg-stone-200 text-stone-700' }}">{{ $product->is_active ? 'Ativo' : 'Inativo' }}</span></td>
                            <td class="px-5 py-4">
                                <div class="flex justify-end gap-3">
                                    <a href="{{ route('admin.products.edit', $product) }}" class="font-medium underline underline-offset-4">Editar</a>
                                    <form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Apagar este produto?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="font-medium text-red-700 underline underline-offset-4">Apagar</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-5 py-12 text-center text-[#777b70]">Ainda não existem produtos.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-6">{{ $products->links() }}</div>
    </section>
@endsection

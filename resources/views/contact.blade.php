@extends('layouts.store')

@section('title', 'Contactos — Casa Forma')

@section('content')
    <section class="mx-auto grid max-w-6xl gap-10 px-5 py-12 sm:px-8 lg:grid-cols-[0.8fr_1.2fr] lg:gap-16">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#777b70]">Estamos aqui para ajudar</p>
            <h1 class="mt-2 font-serif text-4xl sm:text-5xl">Contactos</h1>
            <p class="mt-5 max-w-lg text-sm leading-7 text-[#62655b]">Tem dúvidas sobre um produto, uma encomenda ou a entrega? Envie-nos uma mensagem e a equipa da Casa Forma entrará em contacto consigo.</p>
            <div class="mt-8 rounded-2xl border border-[#e6e3db] bg-white/80 p-5 sm:p-6">
                <h2 class="font-serif text-2xl">A sua loja</h2>
                <p class="mt-3 text-sm leading-6 text-[#62655b]">Respondemos às mensagens assim que possível, em dias úteis.</p>
                <p class="mt-4 text-xs leading-5 text-[#777b70]">Para questões sobre uma compra, indique o número da encomenda na mensagem.</p>
            </div>
        </div>

        <form method="POST" action="{{ route('contact.store') }}" class="grid gap-5 rounded-3xl border border-[#e6e3db] bg-white/80 p-5 sm:grid-cols-2 sm:p-8">
            @csrf
            <label class="grid gap-2 text-sm font-medium">Nome
                <input type="text" name="name" value="{{ old('name', auth()->user()?->name) }}" required maxlength="120" autocomplete="name" class="rounded-xl border border-[#e2dfd6] bg-white px-4 py-3 font-normal outline-none focus:border-[#68705f]">
                @error('name')<span class="text-xs font-normal text-red-700">{{ $message }}</span>@enderror
            </label>
            <label class="grid gap-2 text-sm font-medium">Email
                <input type="email" name="email" value="{{ old('email', auth()->user()?->email) }}" required maxlength="255" autocomplete="email" class="rounded-xl border border-[#e2dfd6] bg-white px-4 py-3 font-normal outline-none focus:border-[#68705f]">
                @error('email')<span class="text-xs font-normal text-red-700">{{ $message }}</span>@enderror
            </label>
            <label class="grid gap-2 text-sm font-medium sm:col-span-2">Assunto
                <input type="text" name="subject" value="{{ old('subject') }}" required maxlength="150" class="rounded-xl border border-[#e2dfd6] bg-white px-4 py-3 font-normal outline-none focus:border-[#68705f]">
                @error('subject')<span class="text-xs font-normal text-red-700">{{ $message }}</span>@enderror
            </label>
            <label class="grid gap-2 text-sm font-medium sm:col-span-2">Mensagem
                <textarea name="message" rows="6" required maxlength="5000" class="rounded-xl border border-[#e2dfd6] bg-white px-4 py-3 font-normal outline-none focus:border-[#68705f]">{{ old('message') }}</textarea>
                @error('message')<span class="text-xs font-normal text-red-700">{{ $message }}</span>@enderror
            </label>
            <button type="submit" class="w-full rounded-full bg-[#303c32] px-6 py-3 text-sm font-medium text-white transition hover:bg-[#465542] sm:col-span-2 sm:w-fit">Enviar mensagem</button>
        </form>
    </section>
@endsection

@extends('layouts.store')

@section('title', 'Criar conta — Casa Forma')

@section('content')
    <section class="mx-auto grid min-h-[65vh] max-w-7xl items-center px-5 py-14 sm:px-8 lg:grid-cols-2 lg:gap-16">
        <div class="hidden min-h-[520px] items-end rounded-3xl bg-[#e8e6dc] bg-[url('https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=1200&q=85')] bg-cover bg-center p-10 lg:flex">
            <div class="max-w-sm rounded-2xl bg-[#f7f5f0]/90 p-6 backdrop-blur-sm">
                <p class="font-serif text-3xl">Um lugar mais seu.</p>
                <p class="mt-2 text-sm leading-6 text-[#62655b]">Crie a sua conta e acompanhe as novidades da Casa Forma.</p>
            </div>
        </div>
        <div class="mx-auto w-full max-w-md">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#777b70]">Casa Forma</p>
            <h1 class="mt-3 font-serif text-4xl">Criar conta</h1>
            <p class="mt-2 text-sm text-[#777b70]">Já tem conta? <a href="{{ route('login') }}" class="font-medium text-[#303c32] underline underline-offset-4">Entrar</a></p>
            <form method="POST" action="{{ route('register.store') }}" class="mt-8 grid gap-5">
                @csrf
                <label class="grid gap-2 text-sm font-medium">Nome
                    <input type="text" name="name" value="{{ old('name') }}" autocomplete="name" required autofocus class="rounded-xl border border-[#e2dfd6] bg-white px-4 py-3 font-normal outline-none focus:border-[#68705f] focus:ring-2 focus:ring-[#68705f]/15">
                    @error('name')<span class="text-xs font-normal text-red-700">{{ $message }}</span>@enderror
                </label>
                <label class="grid gap-2 text-sm font-medium">Email
                    <input type="email" name="email" value="{{ old('email') }}" autocomplete="email" required class="rounded-xl border border-[#e2dfd6] bg-white px-4 py-3 font-normal outline-none focus:border-[#68705f] focus:ring-2 focus:ring-[#68705f]/15">
                    @error('email')<span class="text-xs font-normal text-red-700">{{ $message }}</span>@enderror
                </label>
                <label class="grid gap-2 text-sm font-medium">Palavra-passe
                    <input type="password" name="password" autocomplete="new-password" required class="rounded-xl border border-[#e2dfd6] bg-white px-4 py-3 font-normal outline-none focus:border-[#68705f] focus:ring-2 focus:ring-[#68705f]/15">
                    @error('password')<span class="text-xs font-normal text-red-700">{{ $message }}</span>@enderror
                </label>
                <label class="grid gap-2 text-sm font-medium">Confirmar palavra-passe
                    <input type="password" name="password_confirmation" autocomplete="new-password" required class="rounded-xl border border-[#e2dfd6] bg-white px-4 py-3 font-normal outline-none focus:border-[#68705f] focus:ring-2 focus:ring-[#68705f]/15">
                </label>
                <button type="submit" class="rounded-full bg-[#303c32] px-6 py-3.5 text-sm font-medium text-white transition hover:bg-[#465542]">Criar conta</button>
            </form>
        </div>
    </section>
@endsection

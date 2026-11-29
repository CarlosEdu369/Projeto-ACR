@extends('layouts.store')

@section('title', 'Entrar — Casa Forma')

@section('content')
    <section class="mx-auto grid min-h-[65vh] max-w-7xl items-center px-5 py-14 sm:px-8 lg:grid-cols-2 lg:gap-16">
        <div class="hidden min-h-[520px] items-end rounded-3xl bg-[#e8e6dc] bg-[url('https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?auto=format&fit=crop&w=1200&q=85')] bg-cover bg-center p-10 lg:flex">
            <div class="max-w-sm rounded-2xl bg-[#f7f5f0]/90 p-6 backdrop-blur-sm">
                <p class="font-serif text-3xl">Bem-vindo de volta.</p>
                <p class="mt-2 text-sm leading-6 text-[#62655b]">Entre para continuar a descobrir peças para a sua casa.</p>
            </div>
        </div>
        <div class="mx-auto w-full max-w-md">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#777b70]">A sua conta</p>
            <h1 class="mt-3 font-serif text-4xl">Entrar</h1>
            <p class="mt-2 text-sm text-[#777b70]">Ainda não tem conta? <a href="{{ route('register') }}" class="font-medium text-[#303c32] underline underline-offset-4">Criar conta</a></p>
            <form method="POST" action="{{ route('login.store') }}" class="mt-8 grid gap-5">
                @csrf
                <label class="grid gap-2 text-sm font-medium">Email
                    <input type="email" name="email" value="{{ old('email') }}" autocomplete="email" required autofocus class="rounded-xl border border-[#e2dfd6] bg-white px-4 py-3 font-normal outline-none focus:border-[#68705f] focus:ring-2 focus:ring-[#68705f]/15">
                    @error('email')<span class="text-xs font-normal text-red-700">{{ $message }}</span>@enderror
                </label>
                <label class="grid gap-2 text-sm font-medium">Palavra-passe
                    <input type="password" name="password" autocomplete="current-password" required class="rounded-xl border border-[#e2dfd6] bg-white px-4 py-3 font-normal outline-none focus:border-[#68705f] focus:ring-2 focus:ring-[#68705f]/15">
                    @error('password')<span class="text-xs font-normal text-red-700">{{ $message }}</span>@enderror
                </label>
                <label class="flex items-center gap-2 text-sm text-[#62655b]"><input type="checkbox" name="remember" value="1" class="accent-[#303c32]"> Manter sessão iniciada</label>
                <button type="submit" class="rounded-full bg-[#303c32] px-6 py-3.5 text-sm font-medium text-white transition hover:bg-[#465542]">Entrar na conta</button>
            </form>
        </div>
    </section>
@endsection

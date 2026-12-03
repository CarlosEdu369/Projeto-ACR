<!DOCTYPE html>
<html lang="pt-PT">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#f7f5f0">
        <title>@yield('title', 'Casa Forma — mobiliário com intenção')</title>
        <meta name="description" content="Peças de mobiliário intemporais para viver melhor a sua casa.">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-[#f7f5f0] text-[#252820] antialiased">
        <div class="bg-[#303c32] px-4 py-2 text-center text-xs tracking-wide text-white sm:text-sm">
            Design intemporal, feito para durar · Entrega gratuita em encomendas superiores a 150 €
        </div>
        <header class="border-b border-[#e6e3db] bg-[#f7f5f0]">
            <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-x-4 gap-y-3 px-5 py-5 sm:px-8">
                <a href="{{ route('products.index') }}" class="text-xl font-semibold tracking-[0.2em] sm:text-2xl">CASA FORMA</a>
                <nav aria-label="Navegação principal" class="hidden items-center gap-8 text-sm text-[#5e6258] md:flex">
                    <a href="{{ route('products.index') }}" class="transition hover:text-[#303c32]">Coleção</a>
                    <a href="{{ route('products.index', ['sort' => 'newest']) }}" class="transition hover:text-[#303c32]">Novidades</a>
                    <a href="#sobre" class="transition hover:text-[#303c32]">A nossa ideia</a>
                    <a href="{{ route('contact.show') }}" class="transition hover:text-[#303c32]">Contactos</a>
                </nav>
                <div class="flex items-center gap-3">
                    <a href="{{ route('cart.index') }}" class="text-xs transition hover:text-[#68705f] sm:text-sm">Carrinho <span class="rounded-full bg-[#e9e7df] px-2 py-1">{{ collect(session('cart', []))->sum() }}</span></a>
                    @auth
                        <span class="hidden text-sm text-[#5e6258] sm:inline">Olá, {{ auth()->user()->name }}</span>
                        @if (auth()->user()->role->value === 'administrator')
                            <a href="{{ route('admin.dashboard') }}" class="text-xs underline underline-offset-4 sm:text-sm">Administração</a>
                        @else
                            <a href="{{ route('account.show') }}" class="text-xs underline underline-offset-4 sm:text-sm">A minha conta</a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="text-xs underline underline-offset-4 sm:text-sm">Sair</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-xs transition hover:text-[#68705f] sm:text-sm">Entrar</a>
                        <a href="{{ route('register') }}" class="rounded-full border border-[#303c32] px-4 py-2 text-xs font-medium transition hover:bg-[#303c32] hover:text-white sm:px-5 sm:text-sm">Criar conta</a>
                    @endauth
                </div>
            </div>
            <nav aria-label="Navegação móvel" class="flex gap-6 overflow-x-auto border-t border-[#e6e3db] px-5 py-3 text-xs text-[#5e6258] md:hidden">
                <a href="{{ route('products.index') }}" class="whitespace-nowrap">Coleção</a>
                <a href="{{ route('products.index', ['sort' => 'newest']) }}" class="whitespace-nowrap">Novidades</a>
                <a href="#sobre" class="whitespace-nowrap">A nossa ideia</a>
                <a href="{{ route('contact.show') }}" class="whitespace-nowrap">Contactos</a>
            </nav>
        </header>

        <main>
            @if (session('success'))
                <div role="status" class="mx-auto mt-6 max-w-7xl px-5 sm:px-8">
                    <p class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-900">{{ session('success') }}</p>
                </div>
            @endif
            @if (session('error'))
                <div role="alert" class="mx-auto mt-6 max-w-7xl px-5 sm:px-8">
                    <p class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-900">{{ session('error') }}</p>
                </div>
            @endif
            @yield('content')
        </main>

        <footer id="sobre" class="mt-20 bg-[#303c32] text-white">
            <div class="mx-auto flex max-w-7xl flex-col gap-4 px-5 py-10 sm:flex-row sm:items-end sm:justify-between sm:px-8">
                <div>
                    <p class="text-lg font-semibold tracking-[0.18em]">CASA FORMA</p>
                    <p class="mt-2 max-w-md text-sm leading-6 text-white/70">Mobiliário pensado para acompanhar os seus dias, com materiais honestos e formas que ficam.</p>
                </div>
                <p class="text-xs text-white/60">© {{ now()->year }} Casa Forma</p>
            </div>
        </footer>
        @stack('scripts')
    </body>
</html>

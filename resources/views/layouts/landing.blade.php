<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'BukuKu') }}{{ isset($title) ? ' - ' . ucfirst($title) : '' }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-slate-50 text-slate-900">
    <div class="min-h-screen flex flex-col">
        <header class="bg-white border-b border-slate-200 shadow-sm">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="navbar bg-base-100 shadow-sm">
                    <div class="navbar-start">
                        <div class="dropdown">
                            <div tabindex="0" role="button" class="btn btn-ghost lg:hidden">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 6h16M4 12h8m-8 6h16" />
                                </svg>
                            </div>
                            <ul tabindex="-1"
                                class="menu menu-sm dropdown-content bg-base-100 rounded-box z-1 mt-3 w-52 p-2 shadow">
                                <li><a href="/">Home</a></li>
                                <li><a href="/shop">Shop</a></li>
                                <li><a href="/about">About</a></li>
                                <li><a href="/contact">Contact</a></li>
                            </ul>
                        </div>
                        <a class="btn btn-ghost text-xl" href="/">BukuKu.</a>
                    </div>
                    <div class="navbar-center hidden lg:flex">
                        <ul class="menu menu-horizontal px-1">
                            <li><a href="/">Home</a></li>
                            <li><a href="/shop">Shop</a></li>
                            <li><a href="/about">About</a></li>
                            <li><a href="/contact">Contact</a></li>
                        </ul>
                    </div>
                    <div class="navbar-end flex gap-5">
                        <a
                            href="{{ auth()->check() ? (auth()->user()->role == 'admin' ? route('admin.dashboard') : route('dashboard')) : route('login') }}">
                            <img src="{{ asset('/assets/icon/ri_user-line.svg') }}" alt="User">
                        </a>
                        <a href="/cart">
                            <img src="{{ asset('/assets/icon/ant-design_shopping-cart-outlined.svg') }}" alt="User">
                        </a>
                        <a class="btn btn-primary" href="/shop">Mulai
                            Sekarang</a>
                    </div>
                </div>
            </div>
        </header>

        <main class="flex-1">
            @yield('content')
        </main>

        <footer class="border-t border-slate-200 bg-white py-6">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 text-sm text-slate-500">
                <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                    <p>© {{ date('Y') }} {{ config('app.name', 'BukuKu') }}. Semua hak cipta dilindungi.</p>
                    <div class="flex flex-wrap gap-4">
                        <a href="/" class="hover:text-slate-900">Home</a>
                        <a href="/shop" class="hover:text-slate-900">Shop</a>
                        <a href="/about" class="hover:text-slate-900">About</a>
                        <a href="/contact" class="hover:text-slate-900">Contact</a>
                    </div>
                </div>
            </div>
        </footer>
    </div>
</body>

</html>

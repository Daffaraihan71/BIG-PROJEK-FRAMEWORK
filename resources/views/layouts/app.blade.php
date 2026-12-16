<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', config('app.name', 'ATELIER'))</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-white text-neutral-900 antialiased min-h-screen flex flex-col">

    <!-- Navbar Minimalis ATELIER -->
    <header class="border-b border-neutral-200 bg-white sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <!-- Brand Logo -->
            <a href="{{ route('home') }}" class="text-lg font-bold tracking-[0.25em] uppercase text-black">
                ATELIER
            </a>

            <!-- Navigasi Utama -->
            <nav class="hidden md:flex items-center space-x-7 text-xs font-medium uppercase tracking-wider text-neutral-500">
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') && !request('gender') ? 'text-black font-semibold underline underline-offset-8' : 'hover:text-black' }} transition">
                    Katalog
                </a>
                <a href="{{ route('home', ['gender' => 'pria']) }}" class="{{ request('gender') === 'pria' ? 'text-black font-semibold underline underline-offset-8' : 'hover:text-black' }} transition">
                    Pria
                </a>
                <a href="{{ route('home', ['gender' => 'wanita']) }}" class="{{ request('gender') === 'wanita' ? 'text-black font-semibold underline underline-offset-8' : 'hover:text-black' }} transition">
                    Wanita
                </a>

                @auth
                    @if(auth()->user()->role === 'admin')
                        <span class="text-neutral-300">|</span>
                        <a href="{{ route('categories.index') }}" class="{{ request()->routeIs('categories.*') ? 'text-black font-semibold' : 'hover:text-black' }} transition">Kategori</a>
                        <a href="{{ route('products.index') }}" class="{{ request()->routeIs('products.*') ? 'text-black font-semibold' : 'hover:text-black' }} transition">Produk</a>
                        <a href="{{ route('orders.index') }}" class="{{ request()->routeIs('orders.*') ? 'text-black font-semibold' : 'hover:text-black' }} transition">Pesanan</a>
                    @else
                        <a href="{{ route('orders.index') }}" class="{{ request()->routeIs('orders.*') ? 'text-black font-semibold' : 'hover:text-black' }} transition">Pesanan Saya</a>
                    @endif
                @endauth
            </nav>

            <!-- Tombol Autentikasi & Akses Admin -->
            <div class="flex items-center space-x-3">
                @guest
                    <a href="{{ route('login') }}" class="text-xs font-medium uppercase tracking-wider text-neutral-700 hover:text-black px-2">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="bg-black text-white text-xs font-medium uppercase tracking-wider px-4 py-2.5 hover:bg-neutral-800 transition">
                        Daftar
                    </a>
                @else
                    <span class="text-xs text-neutral-500 hidden sm:inline mr-1">
                        {{ auth()->user()->name }}
                        <span class="uppercase text-[10px] px-1.5 py-0.5 bg-neutral-100 text-neutral-700 ml-1">
                            {{ auth()->user()->role }}
                        </span>
                    </span>

                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('products.index') }}" class="bg-black text-white text-xs font-medium uppercase tracking-wider px-3.5 py-2 hover:bg-neutral-800 transition">
                            Panel Admin
                        </a>
                    @endif

                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="border border-neutral-300 text-xs font-medium uppercase tracking-wider px-3.5 py-2 hover:border-black transition">
                            Keluar
                        </button>
                    </form>
                @endguest
            </div>
        </div>
    </header>

    <!-- Notifikasi Flash Message -->
    <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 mt-6">
        @if(session('success'))
            <div class="bg-neutral-900 text-white text-sm px-4 py-3 flex items-center justify-between">
                <span>{{ session('success') }}</span>
                <button onclick="this.parentElement.remove()" class="text-neutral-400 hover:text-white text-xs uppercase">Tutup</button>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-600 text-white text-sm px-4 py-3 flex items-center justify-between">
                <span>{{ session('error') }}</span>
                <button onclick="this.parentElement.remove()" class="text-red-200 hover:text-white text-xs uppercase">Tutup</button>
            </div>
        @endif
    </div>

    <!-- Konten Halaman -->
    <main class="flex-grow max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 py-8">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="border-t border-neutral-200 py-8 mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between text-xs text-neutral-500 gap-4">
            <span class="tracking-[0.2em] font-semibold text-black uppercase">ATELIER</span>
            <span>&copy; {{ date('Y') }} {{ config('app.name') }}. Esensial Minimalis.</span>
        </div>
    </footer>

</body>
</html>
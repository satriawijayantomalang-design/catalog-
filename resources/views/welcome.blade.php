<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Sistem Inventaris Toko</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />
    </head>
    <body class="antialiased bg-gray-50 text-gray-800 font-[figtree] flex flex-col min-h-screen">
        
        <header class="bg-white shadow-sm border-b border-gray-100">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-16">
                    <div class="flex-shrink-0 flex items-center gap-2">
                        <span class="text-3xl">📦</span>
                        <span class="font-extrabold text-xl tracking-tight text-blue-700">Inventaris<span class="text-gray-800">Pro</span></span>
                    </div>
                    <nav class="flex gap-4 items-center">
                        @if (Route::has('login'))
                            @auth
                                <a href="{{ url('/dashboard') }}" class="text-sm font-semibold text-gray-600 hover:text-blue-600 transition">Dashboard</a>
                            @else
                                <a href="{{ route('login') }}" class="text-sm font-semibold text-gray-600 hover:text-blue-600 transition">Log in</a>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="text-sm font-bold bg-blue-600 text-white px-5 py-2 rounded-full hover:bg-blue-700 shadow-sm transition">Register</a>
                                @endif
                            @endauth
                        @endif
                    </nav>
                </div>
            </div>
        </header>

        <main class="flex-grow flex items-center justify-center bg-gradient-to-br from-blue-50 via-white to-indigo-50 relative overflow-hidden">
            <div class="absolute top-0 right-0 -mr-20 -mt-20 w-96 h-96 rounded-full bg-blue-100 opacity-50 blur-3xl"></div>
            <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-72 h-72 rounded-full bg-indigo-100 opacity-50 blur-3xl"></div>

            <div class="max-w-4xl mx-auto p-6 text-center relative z-10">
                <div class="inline-block px-4 py-1.5 rounded-full bg-blue-100 text-blue-700 font-semibold text-xs tracking-wide uppercase mb-6 shadow-sm border border-blue-200">
                    Catalog Web 
                </div>
                
                <h1 class="text-5xl md:text-6xl font-extrabold text-gray-900 mb-6 leading-tight tracking-tight">
                    Manajemen Stok Barang <br class="hidden md:block">
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-indigo-600">Lebih Cerdas & Terpusat</span>
                </h1>
                
                <p class="text-lg md:text-xl text-gray-500 mb-10 max-w-2xl mx-auto leading-relaxed">
                    Tinggalkan pencatatan manual. Kelola ketersediaan stok, pantau pergerakan produk, dan hindari kehabisan barang dengan sistem inventaris modern yang dirancang untuk efisiensi tinggi.
                </p>

                <div class="flex flex-col sm:flex-row justify-center gap-4">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="bg-blue-600 text-white px-8 py-3.5 rounded-full font-bold hover:bg-blue-700 shadow-lg shadow-blue-200 text-lg transition duration-200 transform hover:-translate-y-1">
                            Buka Dashboard Sistem &rarr;
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="bg-blue-600 text-white px-8 py-3.5 rounded-full font-bold hover:bg-blue-700 shadow-lg shadow-blue-200 text-lg transition duration-200 transform hover:-translate-y-1">
                            Mulai Gunakan Sistem
                        </a>
                        <a href="{{ route('register') }}" class="bg-white text-gray-700 border border-gray-300 px-8 py-3.5 rounded-full font-bold hover:bg-gray-50 shadow-sm text-lg transition duration-200">
                            Buat Akun Baru
                        </a>
                    @endauth
                </div>
            </div>
        </main>

        <footer class="bg-white py-8 border-t border-gray-100">
            <div class="max-w-7xl mx-auto px-4 text-center">
                <p class="text-gray-400 text-sm font-medium">
                    &copy; {{ date('Y') }} Sistem Inventaris Pro. Proyek Aplikasi Web Program Studi Teknik Informatika, UNISKA.
                </p>
            </div>
        </footer>
        
    </body>
</html>
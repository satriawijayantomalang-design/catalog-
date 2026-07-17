<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'InventoriKu') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-gray-50/50 text-gray-700">
        <div class="min-h-screen flex">
            
            <aside class="w-64 bg-white border-r border-gray-200/80 flex flex-col fixed h-screen z-20">
                
                <div class="h-16 flex-shrink-0 flex items-center px-6 border-b border-gray-100 gap-3">
                    <div class="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center shadow-md text-white font-bold text-sm">
                        📦
                    </div>
                    <span class="font-extrabold text-gray-800 tracking-tight text-lg">InventoriKu</span>
                </div>

                <nav class="flex-1 overflow-y-auto py-4 px-4 space-y-1">
                    
                    <p class="px-2 text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-2 mt-2">Menu Utama</p>
                    <a href="{{ route('dashboard') }}" class="flex items-center px-3 py-2 text-xs font-semibold rounded-lg {{ request()->routeIs('dashboard') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }} transition-colors">
                        <span class="mr-3 text-base">🏠</span> Dashboard
                    </a>

                    <p class="px-2 text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-2 mt-4">Master Data</p>
                    <a href="{{ route('products.index') }}" class="flex items-center px-3 py-2 text-xs font-semibold rounded-lg {{ request()->routeIs('products.*') && !request()->routeIs('products.trash') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }} transition-colors">
                        <span class="mr-3 text-base">📦</span> Produk
                    </a>
                    <a href="{{ route('categories.index') }}" class="flex items-center px-3 py-2 text-xs font-semibold rounded-lg {{ request()->routeIs('categories.*') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }} transition-colors">
                        <span class="mr-3 text-base">📁</span> Kategori
                    </a>
                    <a href="{{ route('suppliers.index') }}" class="flex items-center px-3 py-2 text-xs font-semibold rounded-lg {{ request()->routeIs('suppliers.*') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }} transition-colors">
                        <span class="mr-3 text-base">🤝</span> Supplier
                    </a>
                    <a href="{{ route('warehouses.index') }}" class="flex items-center px-3 py-2 text-xs font-semibold rounded-lg {{ request()->routeIs('warehouses.*') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }} transition-colors">
                        <span class="mr-3 text-base">🏢</span> Gudang
                    </a>

                    <p class="px-2 text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-2 mt-4">Stok</p>
                    <a href="{{ route('stocks.index') }}" class="flex items-center px-3 py-2 text-xs font-semibold rounded-lg {{ request()->routeIs('stocks.*') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }} transition-colors">
                        <span class="mr-3 text-base">📊</span> Daftar Stok
                    </a>
                    <a href="{{ route('stock-adjustments.index') }}" class="flex items-center px-3 py-2 text-xs font-semibold rounded-lg {{ request()->routeIs('stock-adjustments.*') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }} transition-colors">
                        <span class="mr-3 text-base">⚖️</span> Penyesuaian Stok
                    </a>
                    <a href="{{ route('warehouse-transfers.index') }}" class="flex items-center px-3 py-2 text-xs font-semibold rounded-lg {{ request()->routeIs('warehouse-transfers.*') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }} transition-colors">
                        <span class="mr-3 text-base">🔄</span> Transfer Gudang
                    </a>
                    <a href="{{ route('products.trash') }}" class="flex items-center px-3 py-2 text-xs font-semibold rounded-lg {{ request()->routeIs('products.trash') ? 'bg-red-50 text-red-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }} transition-colors">
                        <span class="mr-3 text-base">🗑️</span> Tong Sampah
                    </a>

                    <p class="px-2 text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-2 mt-4">Pembelian</p>
                    <a href="{{ route('purchase-orders.index') }}" class="flex items-center px-3 py-2 text-xs font-semibold rounded-lg {{ request()->routeIs('purchase-orders.*') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }} transition-colors">
                        <span class="mr-3 text-base">📄</span> Purchase Order
                    </a>
                    <a href="{{ route('goods-receipts.index') }}" class="flex items-center px-3 py-2 text-xs font-semibold rounded-lg {{ request()->routeIs('goods-receipts.*') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }} transition-colors">
                        <span class="mr-3 text-base">📥</span> Penerimaan Barang
                    </a>
                    <a href="{{ route('supplier-debts.index') }}" class="flex items-center px-3 py-2 text-xs font-semibold rounded-lg {{ request()->routeIs('supplier-debts.*') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }} transition-colors">
                        <span class="mr-3 text-base">💸</span> Hutang Supplier
                    </a>

                    <p class="px-2 text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-2 mt-4">Laporan</p>
                    <a href="{{ route('reports.stock') }}" class="flex items-center px-3 py-2 text-xs font-semibold rounded-lg {{ request()->routeIs('reports.stock') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }} transition-colors">
                        <span class="mr-3 text-base">📊</span> Laporan Stok
                    </a>
                    <a href="{{ route('reports.purchase') }}" class="flex items-center px-3 py-2 text-xs font-semibold rounded-lg text-gray-600 hover:bg-gray-50 hover:text-gray-900 transition-colors">
                        <span class="mr-3 text-base">📑</span> Laporan Pembelian
                    </a>

                    <p class="px-2 text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-2 mt-4">Pengaturan</p>
                    <a href="{{ route('profile.edit') }}" class="flex items-center px-3 py-2 text-xs font-semibold rounded-lg {{ request()->routeIs('profile.edit') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }} transition-colors">
                        <span class="mr-3 text-base">👥</span> Profil Pengguna
                    </a>
                </nav>

                <div class="flex-shrink-0 p-4 border-t border-gray-100 bg-white">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <a href="{{ route('logout') }}" 
                           onclick="event.preventDefault(); this.closest('form').submit();"
                           class="flex items-center w-full px-3 py-2.5 text-sm font-bold text-red-600 rounded-lg hover:bg-red-50 transition-colors cursor-pointer">
                            <span class="mr-3 text-lg">🚪</span> Logout
                        </a>
                    </form>
                </div>
            </aside>

            <div class="flex-1 pl-64 flex flex-col min-h-screen">
                
                <header class="h-16 bg-white border-b border-gray-200/80 flex items-center justify-between px-8 fixed right-0 left-64 top-0 z-10 shadow-sm/50">
                    <div class="text-sm font-bold text-gray-800">
                        {{ $header ?? 'Sistem Inventoris' }}
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="text-xs font-medium text-gray-500">Halo, <strong class="text-gray-700">{{ Auth::user()->name }}</strong></span>
                        <div class="w-8 h-8 rounded-full bg-indigo-600 flex items-center justify-center text-white text-xs font-bold uppercase shadow-inner">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                    </div>
                </header>

                <main class="flex-1 p-8 pt-24 bg-gray-50/30">
                    {{ $slot }}
                </main>
            </div>

        </div>
    </body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Kasir - @yield('title')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100 font-sans">

    <div class="flex h-screen overflow-hidden">
        <div class="w-64 bg-indigo-900 text-white flex flex-col justify-between hidden md:flex">
            <div class="p-5">
                <h1 class="text-2xl font-bold tracking-wider mb-10 text-center flex items-center justify-center gap-2">
                    <i class="fa-solid fa-cash-register text-amber-400"></i> KasirBoy
                </h1>
                <nav class="space-y-2">
    <a href="{{ url('/') }}" class="flex items-center gap-3 p-3 rounded-lg hover:bg-indigo-800 transition">
        <i class="fa-solid fa-chart-pie w-5"></i> Dashboard
    </a>

    <a href="{{ url('/katalog') }}" class="flex items-center gap-3 p-3 rounded-lg hover:bg-indigo-800 transition">
        <i class="fa-solid fa-store w-5"></i> Katalog Belanja
    </a>

    <a href="{{ url('/products') }}" class="flex items-center gap-3 p-3 rounded-lg hover:bg-indigo-800 transition">
        <i class="fa-solid fa-box w-5"></i> Data Produk
    </a>

    <a href="{{ url('/purchases') }}" class="flex items-center gap-3 p-3 rounded-lg hover:bg-indigo-800 transition">
        <i class="fa-solid fa-truck-ramp-box w-5"></i> Pembelian Stok
    </a>
</nav>

                    <a href="{{ route('sales.index') }}" class="flex items-center gap-3 p-3 rounded-lg hover:bg-indigo-800 transition {{ Request::routeIs('sales.index') ? 'bg-indigo-700 font-semibold' : '' }}">
                        <i class="fa-solid fa-cart-shopping w-5"></i> Transaksi Kasir
                    </a>

                    <a href="{{ route('finances.index') }}" class="flex items-center gap-3 p-3 rounded-lg hover:bg-indigo-800 transition {{ Request::routeIs('finances.index') ? 'bg-indigo-700 font-semibold' : '' }}">
                        <i class="fa-solid fa-wallet w-5"></i> Keuangan & Kas
                    </a>
                </nav>
            </div>
            <div class="p-5 border-t border-indigo-800 text-sm text-indigo-300 text-center">
                &copy; 2026 KasirBoy App
            </div>
        </div>

        <div class="flex-1 flex flex-col overflow-y-auto">
            <header class="bg-white shadow-sm px-6 py-4 flex justify-between items-center">
                <button class="text-gray-500 md:hidden text-2xl"><i class="fa-solid fa-bars"></i></button>
                <div class="text-xl font-semibold text-gray-700">@yield('title')</div>
                <div class="flex items-center gap-3">
                    <span class="text-sm bg-indigo-100 text-indigo-800 px-3 py-1 rounded-full font-medium">Administrator</span>
                    <i class="fa-solid fa-circle-user text-3xl text-gray-400"></i>
                </div>
            </header>

            <main class="p-6 flex-1">
                @yield('content')
            </main>
        </div>
    </div>

</body>
</html>
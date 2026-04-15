<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>CHANDRA LAUNDRY</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col md:flex-row">
    
    <!-- Sidebar -->
    <div class="w-full md:w-60 bg-white border-r border-gray-200 flex flex-col">
        <div class="p-4 border-b border-gray-200">
            <h2 class="font-bold text-lg text-gray-800 tracking-tight">CHANDRA LDY</h2>
        </div>
        
        <nav class="flex-1 p-2 space-y-1">
            <a href="{{ route('dashboard') }}" class="block px-4 py-2 rounded text-sm {{ request()->routeIs('dashboard') ? 'bg-gray-100 font-bold text-gray-900 border-l-4 border-blue-600' : 'text-gray-600 hover:bg-gray-50' }}">
                Dashboard
            </a>
            @if(auth()->user()->id_level != 3)
            <a href="/transaksi" class="block px-4 py-2 rounded text-sm {{ request()->is('transaksi*') ? 'bg-gray-100 font-bold text-gray-900 border-l-4 border-blue-600' : 'text-gray-600 hover:bg-gray-50' }}">
                Transaksi
            </a>
            @endif
            @if(auth()->user()->id_level == 1)
            <a href="/customer" class="block px-4 py-2 rounded text-sm {{ request()->is('customer*') ? 'bg-gray-100 font-bold text-gray-900 border-l-4 border-blue-600' : 'text-gray-600 hover:bg-gray-50' }}">
                Data Customer
            </a>
            <a href="/service" class="block px-4 py-2 rounded text-sm {{ request()->is('service*') ? 'bg-gray-100 font-bold text-gray-900 border-l-4 border-blue-600' : 'text-gray-600 hover:bg-gray-50' }}">
                Jenis Layanan
            </a>
            @endif
            <a href="/laporan" class="block px-4 py-2 rounded text-sm {{ request()->is('laporan*') ? 'bg-gray-100 font-bold text-gray-900 border-l-4 border-blue-600' : 'text-gray-600 hover:bg-gray-50' }}">
                Laporan
            </a>
        </nav>

        <div class="p-4 border-t border-gray-200">
            <div class="mb-4 text-xs">
                <p class="font-bold text-gray-700">{{ auth()->user()->name }}</p>
                <p class="text-gray-500 capitalize">
                    {{ auth()->user()->id_level == 1 ? 'Admin' : (auth()->user()->id_level == 2 ? 'Operator' : 'Pimpinan') }}
                </p>
            </div>
            <form action="/logout" method="POST">
                @csrf
                <button type="submit" class="w-full text-left text-sm text-red-600 font-bold hover:underline">
                    Log out
                </button>
            </form>
        </div>
    </div>

    <!-- Main Content -->
    <div class="flex-1 p-4 md:p-6 overflow-auto">
        @if(session('pesan'))
        <div class="mb-4 bg-green-50 border-l-4 border-green-500 text-green-700 p-3 text-sm flex justify-between items-center">
            <span>{{ session('pesan') }}</span>
        </div>
        @endif

        @yield('content')
    </div>
</body>
</html>

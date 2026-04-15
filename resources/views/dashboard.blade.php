@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto py-4">
    <div class="mb-6">
        <h1 class="text-xl font-bold text-gray-800">Ringkasan Data</h1>
        <p class="text-gray-600 text-sm">Dashboard informasi laundry</p>
    </div>

    <!-- Stats Row -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-8">
        <div class="bg-white p-4 border border-gray-200 rounded shadow-sm">
            <p class="text-gray-500 text-xs uppercase font-bold mb-1">Total Pelanggan</p>
            <p class="text-2xl font-bold">{{ number_format($total_customer) }} Orang</p>
        </div>
        <div class="bg-white p-4 border border-gray-200 rounded shadow-sm">
            <p class="text-gray-500 text-xs uppercase font-bold mb-1">Total Pesanan</p>
            <p class="text-2xl font-bold">{{ number_format($total_order) }} Transaksi</p>
        </div>
        <div class="bg-white p-4 border border-gray-200 rounded shadow-sm">
            <p class="text-gray-500 text-xs uppercase font-bold mb-1">Total Pendapatan</p>
            <p class="text-2xl font-bold text-green-600">Rp {{ number_format($total_income) }}</p>
        </div>
    </div>

    <!-- Status Table / List -->
    <div class="bg-white border border-gray-200 rounded shadow-sm overflow-hidden">
        <div class="p-4 border-b border-gray-200 bg-gray-50">
            <h2 class="font-bold text-gray-700">Status Pengerjaan Cucian</h2>
        </div>
        <div class="p-4 grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="flex justify-between items-center p-3 bg-gray-50 rounded border border-gray-100">
                <span class="text-sm">Proses</span>
                <span class="bg-orange-500 text-white px-2 py-1 rounded text-xs font-bold">{{ $proses }}</span>
            </div>
            <div class="flex justify-between items-center p-3 bg-gray-50 rounded border border-gray-100">
                <span class="text-sm">Siap Ambil</span>
                <span class="bg-blue-500 text-white px-2 py-1 rounded text-xs font-bold">{{ $selesai }}</span>
            </div>
            <div class="flex justify-between items-center p-3 bg-gray-50 rounded border border-gray-100">
                <span class="text-sm">Sudah Diambil</span>
                <span class="bg-green-500 text-white px-2 py-1 rounded text-xs font-bold">{{ $diambil }}</span>
            </div>
        </div>
    </div>

    <div class="mt-8 text-center text-gray-400 text-xs italic">
        Sistem Informasi Laundry Chandra &copy; {{ date('Y') }}
    </div>
</div>
@endsection

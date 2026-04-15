@extends('layouts.app')
@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex justify-between items-center bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
        <h1 class="text-2xl font-bold text-slate-800 tracking-tight">Laporan Pendapatan</h1>
        <div class="bg-blue-600 text-white px-5 py-3 rounded-xl font-extrabold text-lg shadow-lg shadow-blue-600/30">
            Total: Rp {{ number_format($orders->sum('total')) }}
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm whitespace-nowrap">
                <thead class="bg-slate-50/80 border-b border-slate-200">
                    <tr>
                        <th class="p-4 font-bold text-slate-600">Tanggal</th>
                        <th class="p-4 font-bold text-slate-600">Kode Order</th>
                        <th class="p-4 font-bold text-slate-600">Pelanggan</th>
                        <th class="p-4 font-bold text-slate-600 text-right">Nominal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($orders as $o)
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="p-4 font-medium text-slate-600">{{ \Carbon\Carbon::parse($o->order_date)->format('d M Y') }}</td>
                        <td class="p-4 font-mono text-blue-600 font-bold tracking-tight">{{ $o->order_code }}</td>
                        <td class="p-4 font-medium text-slate-700">{{ $o->customer_name }}</td>
                        <td class="p-4 text-right font-bold text-slate-800">Rp {{ number_format($o->total) }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="p-8 text-center text-slate-400">
                            <i class="fas fa-box-open text-4xl mb-3 opacity-50"></i>
                            <p>Belum ada transaksi</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

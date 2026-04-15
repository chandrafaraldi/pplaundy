@extends('layouts.app')
@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <div class="flex justify-between items-end mb-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 tracking-tight">Daftar Transaksi</h1>
            <p class="text-slate-500 text-sm mt-1">Input dan kelola cucian pelanggan.</p>
        </div>
        <div class="relative w-64">
            <input type="text" id="searchInput" placeholder="Cari pelanggan/kode..." class="w-full px-4 py-2 border border-slate-200 rounded-xl bg-white shadow-sm focus:ring-2 focus:ring-blue-500 outline-none text-sm transition-all">
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Form Input -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200 h-max">
            <h3 class="font-bold mb-5 flex items-center gap-2 text-blue-600 border-b pb-3">
                Transaksi Baru
            </h3>
            <form action="/transaksi/simpan" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-500 mb-1 uppercase tracking-wide">Pilih Customer</label>
                    <select name="id_customer" class="w-full p-2.5 border border-slate-200 rounded-xl bg-slate-50 outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white transition-all" required>
                        <option value="">-- Pilih --</option>
                        @foreach($customers as $c)
                        <option value="{{ $c->id_customer }}">{{ $c->customer_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 mb-1 uppercase tracking-wide">Jenis Layanan</label>
                    <select name="harga_per_kg" class="w-full p-2.5 border border-slate-200 rounded-xl bg-slate-50 outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white transition-all" required>
                        <option value="">-- Pilih --</option>
                        @foreach($services as $s)
                        <option value="{{ $s->price }}">{{ $s->service_name }} (Rp{{ number_format($s->price) }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 mb-1 uppercase tracking-wide">Berat (Kg)</label>
                    <input type="number" step="0.01" name="berat_kg" class="w-full p-2.5 border border-slate-200 rounded-xl bg-slate-50 outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white transition-all" placeholder="Contoh: 2 atau 2.5" required>
                </div>
                <button type="submit" class="w-full bg-blue-600 text-white p-3 rounded-xl font-bold hover:bg-blue-700 hover:shadow-lg transition-all active:scale-95">Simpan Transaksi</button>
            </form>
        </div>

        <!-- Tabel Transaksi -->
        <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm whitespace-nowrap">
                    <thead class="bg-slate-50/80 border-b border-slate-200">
                        <tr>
                            <th class="p-4 font-bold text-slate-600">Kode</th>
                            <th class="p-4 font-bold text-slate-600">Pelanggan</th>
                            <th class="p-4 font-bold text-slate-600">Total</th>
                            <th class="p-4 font-bold text-slate-600 text-center">Status</th>
                            <th class="p-4 font-bold text-slate-600 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($orders as $o)
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="p-4 font-mono text-blue-600 font-bold tracking-tight">{{ $o->order_code }}</td>
                            <td class="p-4 font-medium text-slate-700">{{ $o->customer_name }}</td>
                            <td class="p-4 font-bold text-slate-700">Rp {{ number_format($o->total) }}</td>
                            <td class="p-4 text-center">
                                @if($o->order_status == 0)
                                    <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-orange-100 text-orange-600 border border-orange-200">Proses</span>
                                @elseif($o->order_status == 1)
                                    <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-blue-100 text-blue-600 border border-blue-200">Siap Ambil</span>
                                @else
                                    <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-green-100 text-green-600 border border-green-200">Diambil</span>
                                @endif
                            </td>
                            <td class="p-4 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    @if($o->order_status < 2)
                                        <a href="{{ route('status.update', $o->id_order) }}" 
                                           class="px-3 py-1.5 rounded-lg text-[10px] uppercase tracking-wider font-bold transition-all shadow-sm {{ $o->order_status == 0 ? 'bg-orange-500 text-white hover:bg-orange-600 shadow-orange-200' : 'bg-blue-600 text-white hover:bg-blue-700 shadow-blue-200' }}">
                                            {{ $o->order_status == 0 ? 'Selesaikan' : 'Ambil' }}
                                        </a>
                                    @endif
                                    <button onclick="window.print()" class="px-2 h-8 flex items-center justify-center bg-slate-100 text-slate-500 rounded-lg hover:bg-slate-200 hover:text-slate-800 transition-all text-[10px] font-bold uppercase tracking-wider" title="Cetak Nota">
                                        Print
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('searchInput').addEventListener('keyup', function() {
        let text = this.value.toLowerCase();
        let rows = document.querySelectorAll('tbody tr');
        
        rows.forEach(row => {
            let matches = row.innerText.toLowerCase().includes(text);
            row.style.display = matches ? '' : 'none';
        });
    });
</script>
@endsection

@extends('layouts.app')
@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <h1 class="text-2xl font-bold text-slate-800 tracking-tight">Master Layanan</h1>
    
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
        <!-- Input Form -->
        <form action="/service/simpan" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
            @csrf
            <input type="text" name="service_name" class="p-2.5 border border-slate-200 rounded-xl bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition-all" placeholder="Nama Layanan (Contoh: Cuci Gosok)" required>
            <div class="flex gap-2">
                <input type="number" name="price" class="flex-1 p-2.5 border border-slate-200 rounded-xl bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition-all" placeholder="Harga per Kg" required>
                <button type="submit" class="bg-blue-600 text-white px-6 py-2.5 rounded-xl font-bold hover:bg-blue-700 hover:shadow-lg transition-all active:scale-95">Simpan</button>
            </div>
        </form>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-slate-200">
                    <tr>
                        <th class="pb-3 px-2 font-bold text-slate-600">Jenis Layanan</th>
                        <th class="pb-3 px-2 font-bold text-slate-600">Harga / Kg</th>
                        <th class="pb-3 px-2 font-bold text-slate-600 text-center w-24">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($services as $s)
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="py-4 px-2 font-medium text-slate-700">{{ $s->service_name }}</td>
                        <td class="py-4 px-2 font-bold text-blue-600">Rp {{ number_format($s->price) }}</td>
                        <td class="py-4 px-2 text-center">
                            <a href="/service/hapus/{{ $s->id_service }}" onclick="return confirm('Hapus layanan?')" class="inline-flex items-center justify-center w-8 h-8 text-red-500 hover:bg-red-50 hover:text-red-700 rounded-lg transition-colors">
                                <i class="fas fa-trash-alt"></i>
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

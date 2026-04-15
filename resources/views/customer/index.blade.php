@extends('layouts.app')
@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <h1 class="text-2xl font-bold text-slate-800 tracking-tight">Master Data Customer</h1>
    
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
        <!-- Input Form -->
        <form action="/customer/simpan" method="POST" class="flex flex-col md:flex-row gap-4 mb-6">
            @csrf
            <input type="text" name="customer_name" class="flex-1 p-2.5 border border-slate-200 rounded-xl bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition-all" placeholder="Nama Customer" required>
            <input type="text" name="phone" class="flex-1 p-2.5 border border-slate-200 rounded-xl bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition-all" placeholder="No HP" required>
            <input type="text" name="address" class="flex-2 p-2.5 border border-slate-200 rounded-xl bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition-all" placeholder="Alamat" required>
            <button class="bg-green-600 text-white px-6 py-2.5 rounded-xl flex items-center justify-center gap-2 font-bold hover:bg-green-700 hover:shadow-lg transition-all active:scale-95">
                Tambah
            </button>
        </form>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm whitespace-nowrap">
                <thead class="border-b border-slate-200">
                    <tr>
                        <th class="pb-3 px-2 font-bold text-slate-600">Nama</th>
                        <th class="pb-3 px-2 font-bold text-slate-600">No HP</th>
                        <th class="pb-3 px-2 font-bold text-slate-600">Alamat</th>
                        <th class="pb-3 px-2 font-bold text-slate-600 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($customers as $c)
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="py-4 px-2 font-medium text-slate-700">{{ $c->customer_name }}</td>
                        <td class="py-4 px-2 font-medium text-slate-700">{{ $c->phone }}</td>
                        <td class="py-4 px-2 text-slate-500">{{ $c->address }}</td>
                        <td class="py-4 px-2 text-center">
                            <a href="/customer/hapus/{{ $c->id_customer }}" onclick="return confirm('Yakin menghapus customer ini?')" class="inline-flex items-center justify-center w-8 h-8 text-red-500 hover:bg-red-50 hover:text-red-700 rounded-lg transition-colors" title="Hapus">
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

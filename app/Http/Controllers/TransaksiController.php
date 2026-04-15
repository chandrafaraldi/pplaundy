<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class TransaksiController extends Controller
{
    public function index()
    {
        if (auth()->user()->id_level == 3) return redirect('/laporan');
        
        $services = DB::table('type_of_service')->get();
        $customers = DB::table('customer')->get();
        $orders = DB::table('trans_order')
            ->join('customer', 'trans_order.id_customer', '=', 'customer.id_customer')
            ->select('trans_order.*', 'customer.customer_name')->get();
        return view('transaksi.index', compact('services', 'customers', 'orders'));
    }

    public function simpan(Request $request)
    {
        if (auth()->user()->id_level == 3) abort(403);
        $totalBayar = $request->harga_per_kg * $request->berat_kg;
        DB::table('trans_order')->insert([
            'id_customer' => $request->id_customer,
            'order_code'  => 'ORD-' . time(),
            'order_date'  => now(),
            'order_status'=> 0,
            'total'       => $totalBayar,
            'created_at'  => now(),
            'updated_at'  => now()
        ]);
        return back()->with('pesan', 'Transaksi Berhasil Disimpan.');
    }

    public function ambil($id)
    {
        DB::table('trans_order')->where('id_order', $id)->update(['order_status' => 1]);
        return back()->with('pesan', 'Pakaian Telah Diambil.');
    }
    public function updateStatus($id) {
    $order = \App\Models\TransOrder::findOrFail($id);

    if ($order->order_status == 0) {
        $order->update(['order_status' => 1]); // Jadi SIAP AMBIL
    } else {
        $order->update(['order_status' => 2]); // Jadi DIAMBIL
    }

    return redirect()->back()->with('pesan', 'Status Berhasil Diperbarui!');
}
}
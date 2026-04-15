<?php
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;

Route::get('/login', fn() => view('login'))->name('login');
Route::post('/login', function (Request $r) {
    if (Auth::attempt($r->only('username', 'password'))) {
        $r->session()->regenerate();
        return redirect('/');
    }
    return back()->with('error', 'Username/password salah');
});

Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/transaksi', [TransaksiController::class, 'index'])->name('transaksi');
    Route::post('/transaksi/simpan', [TransaksiController::class, 'simpan']);
    Route::get('/transaksi/ambil/{id}', [TransaksiController::class, 'ambil']);
    
    // Master Customer
    Route::get('/customer', function() {
        if(auth()->user()->id_level != 1) abort(403);
        $customers = DB::table('customer')->get();
        return view('customer.index', compact('customers'));
    });
    Route::post('/customer/simpan', function(Request $r) {
        DB::table('customer')->insert([
            'customer_name' => $r->customer_name,
            'phone' => $r->phone,
            'address' => $r->address,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        return back()->with('pesan', 'Customer berhasil ditambah');
    });
    Route::get('/customer/hapus/{id}', function($id) {
        DB::table('trans_order')->where('id_customer', $id)->delete();
        DB::table('customer')->where('id_customer', $id)->delete();
        return back()->with('pesan', 'Customer berhasil dihapus');
    });

    // Master Layanan (Service)
    Route::get('/service', function() {
        if(auth()->user()->id_level != 1) abort(403);
        $services = DB::table('type_of_service')->get();
        return view('service.index', compact('services'));
    });
    Route::post('/service/simpan', function(Request $r) {
        DB::table('type_of_service')->insert([
            'service_name' => $r->service_name,
            'price' => $r->price,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        return back()->with('pesan', 'Layanan berhasil ditambah');
    });
    Route::get('/service/hapus/{id}', function($id) {
        DB::table('type_of_service')->where('id_service', $id)->delete();
        return back()->with('pesan', 'Layanan berhasil dihapus');
    });

    Route::get('/laporan', function() {
        $orders = DB::table('trans_order')->join('customer', 'trans_order.id_customer', '=', 'customer.id_customer')->get();
        return view('laporan.index', compact('orders'));
    });
    
    Route::post('/logout', function (Request $r) {
        Auth::logout(); $r->session()->invalidate();
        return redirect('/login');
    });
    Route::get('/transaksi/status/{id}', [TransaksiController::class, 'updateStatus'])->name('status.update');
});

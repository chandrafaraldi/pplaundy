<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $total_customer = \DB::table('customer')->count();
        $total_order = \DB::table('trans_order')->count();
        $total_income = \DB::table('trans_order')->sum('total');
        
        $proses = \DB::table('trans_order')->where('order_status', 0)->count();
        $selesai = \DB::table('trans_order')->where('order_status', 1)->count();
        $diambil = \DB::table('trans_order')->where('order_status', 2)->count();

        return view('dashboard', compact(
            'total_customer', 
            'total_order', 
            'total_income', 
            'proses', 
            'selesai', 
            'diambil'
        ));
    }
}

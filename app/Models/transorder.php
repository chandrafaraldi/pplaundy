<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransOrder extends Model
{
    protected $table = 'trans_order';
    protected $primaryKey = 'id_order';
    
    protected $fillable = [
    'id_customer', 
    'order_code', 
    'order_date', 
    'order_status', 
    'total'
];

// Pastikan relasi ke customer ada agar nama pelanggan muncul di tabel
    public function customer() {
        return $this->belongsTo(Customer::class, 'id_customer');
    }
}
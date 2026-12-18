<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailTransaksi extends Model
{
    protected $table = 'detail_transaksi';
    protected $primaryKey = 'detailID';
    public $timestamps = false;
    protected $fillable = [
        'transaksiID',
        'menuID',
        'kuantitas',
        'subtotal'
    ];

    public function transaksi()
    {
        return $this->belongsTo(Transaksi::class, 'transaksiID', 'transaksiID');
    }

    public function menu()
    {
        return $this->belongsTo(Menu::class, 'menuID', 'menuID');
    }
}
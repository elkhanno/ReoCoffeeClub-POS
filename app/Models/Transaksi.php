<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $table = 'transaksi';
    protected $primaryKey = 'transaksiID';
    protected $fillable = [
        'kode_transaksi',
        'userID',
        'tanggal',
        'total',
        'metode',
        'uang_diterima',
        'kembalian',
        'status'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'userID', 'userID');
    }

    public function detailTransaksi()
    {
        return $this->hasMany(DetailTransaksi::class, 'transaksiID', 'transaksiID');
    }
}
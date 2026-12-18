<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BahanBaku extends Model
{
    protected $table = 'bahan_baku';
    protected $primaryKey = 'bahanID';
    protected $fillable = [
        'kode_bahan',
        'nama_Bahan',
        'stok',
        'satuan',
        'status_tersedia',
        'keterangan_terakhir'
    ];

    public function resep()
    {
        return $this->hasMany(Resep::class, 'bahanID', 'bahanID');
    }
}
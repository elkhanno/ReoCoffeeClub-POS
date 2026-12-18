<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $table = 'menu';
    protected $primaryKey = 'menuID';
    protected $fillable = [
        'namaMenu',
        'kategori',
        'harga',
        'gambar',
        'status_aktif',
        'status_tersedia'
    ];

    public function resep()
    {
        return $this->hasMany(Resep::class, 'menuID', 'menuID');
    }

    // Pengecekan otomatis apakah stok seluruh bahan cukup sesuai jumlah porsi ($qty)
    public function cekKetersediaanStok(int $qty = 1): bool
    {
        foreach ($this->resep as $r) {
            $kebutuhanTotal = $r->jumlah * $qty;
            if (!$r->bahanBaku || $r->bahanBaku->stok < $kebutuhanTotal) {
                return false; // Ada bahan yang kurang untuk total porsi -> Tolak
            }
        }
        return true;
    }
}
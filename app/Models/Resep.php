<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Resep extends Model
{
    protected $table = 'resep';
    protected $primaryKey = 'resepID';
    public $timestamps = false;
    protected $fillable = ['menuID', 'bahanID', 'jumlah'];

    public function menu()
    {
        return $this->belongsTo(Menu::class, 'menuID', 'menuID');
    }

    public function bahanBaku()
    {
        return $this->belongsTo(BahanBaku::class, 'bahanID', 'bahanID');
    }
}
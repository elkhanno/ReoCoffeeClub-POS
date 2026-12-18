<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'users';
    protected $primaryKey = 'userID';

    protected $fillable = [
        'nama',
        'username',
        'password',
        'role',
        'status_akun',
        'pin_otorisasi'
    ];

    protected $hidden = [
        'password',
        'pin_otorisasi'
    ];
}
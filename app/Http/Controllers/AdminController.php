<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BahanBaku;
use App\Models\Menu;
use App\Models\Transaksi;
use App\Models\User;

class AdminController extends Controller
{
    // Wireframe 4: Main Dashboard Admin
    public function dashboard()
    {
        return view('admin.dashboard');
    }
}
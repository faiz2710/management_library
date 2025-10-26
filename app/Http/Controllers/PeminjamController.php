<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class PeminjamController extends Controller
{
    public function index()
    {
        $barang = Barang::all();
        return view('peminjam.index', compact('barang'));
    }
    
}

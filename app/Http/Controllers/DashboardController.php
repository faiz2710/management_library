<?php


namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $barang = Barang::where('status', 'baik')->latest()->get();
        return view('dashboard', compact('barang'));
    }
}
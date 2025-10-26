<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Form;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FormController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $barang = Barang::where('status', 'Tersedia')->latest()->get();
        return view('dashboard', compact('barang'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('form.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'nama_peminjam' => 'required|string|max:255',
            'nama_buku' => 'required|string|max:255',
            'jumlah_buku' => 'required|integer|min:1',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
        ]);

        $barang = Barang::findOrFail($data['barang_id']);
        $jumlah = (int) $data['jumlah_buku'];

        // Jalankan transaksi database
        DB::transaction(function () use ($data, $barang, $jumlah) {
            Form::create([
                'user_id' => auth()->id(),
                'barang_id' => $barang->id,
                'nama_peminjam' => $data['nama_peminjam'],
                'nama_buku' => $data['nama_buku'],
                'jumlah_buku' => $data['jumlah_buku'],
                'tanggal_pinjam' => $data['tanggal_pinjam'],
                'tanggal_kembali' => $data['tanggal_kembali'],
                'status_buku' => 'Dipinjam',
            ]);

            $barang->update([
                'stok' => $barang->stok - $jumlah,
            ]);

            if ($barang->stok <= 0) {
                $barang->update(['status' => 'Tidak Tersedia']);
            }
        });

        return redirect()->route('dashboard')->with('success', 'Pesanan berhasil dibuat!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $barang = Barang::findOrFail($id);
        return view('form.create', compact('barang'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}

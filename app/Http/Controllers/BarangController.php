<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index()
    {
        $barang = Barang::all();
        return view('peminjam.index', compact('barang'));
    }

    public function create()
    {
        return view('peminjam.barang.create');
    }
    public function store(Request $request) {

        $ValidateData = $request->validate([
            'nama' => 'required',
            'stok' => 'required',
            'status' => 'required',
            'deskripsi' => 'required',
            'gambar' => 'image|file|mimes:png,jpg,jpeg,gif,svg'
        ]);

        if ($request->hasFile('gambar')) {
            $path = $request->file('gambar')->store('product', 'public');
            $ValidateData['gambar'] = $path;
        }

        Barang::create($ValidateData);
        return redirect()->route('peminjam.index')->with('success', 'product Berhasil Ditambahkan!');
    }

    
    
    public function edit($id)
    {
        $barang = Barang::findOrFail($id);
        return view('peminjam.product.edit', compact('barang'));
    }

    public function update(Request $request, $id)
{
    $barang = Barang::findOrFail($id);
    $validated = $request->validate([
        'nama' => 'required|string|max:255',
        'stok' => 'required|integer|min:1',
        'deskripsi' => 'nullable|string',
        'gambar' => 'nullable|image|max:2048'
    ]);

    if ($request->hasFile('gambar')) {
        $path = $request->file('gambar')->store('images', 'public');
        $validated['gambar'] = $path;
    }

    $barang->update($validated);

    return redirect()->route('peminjam.index')->with('success', 'Produk berhasil diperbarui!');
}


    public function destroy($id)
    {
        $barang = Barang::findOrFail($id);
        $barang->delete();
        return redirect()->route('peminjam.index')->with('success', 'product Berhasil Dihapus!');
    }
}
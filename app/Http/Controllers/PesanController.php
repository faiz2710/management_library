<?php

namespace App\Http\Controllers;

use App\Models\Form;
use App\Models\Barang;
use Auth;
use Illuminate\Http\Request;

class PesanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pesanan = Form::with('barang')->latest()->get();
        return view('pinjam.index', compact('pesanan'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // load a single Form (not a collection)
        $pesanan = Form::with('barang')->findOrFail($id);

        // pass product separately if the view expects $product
        $barang = $pesanan->barang;

        return view('pesan.show', compact('pesanan', 'barang'));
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
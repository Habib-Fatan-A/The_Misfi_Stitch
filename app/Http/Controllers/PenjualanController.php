<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penjualan;
use App\Models\Barang;
use App\Models\User;

class PenjualanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $Penjualan = Penjualan::all();
        return view('home.Penjualan.index', compact('Penjualan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $Barang = Barang::all();
        $User = User::all();
        return view('home.Penjualan.tambah', compact('Barang', 'User'));
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'tanggal_penjualan' => 'required|date',
            'id_barang' => 'required|exists:barangs,id',
            'nama_pembeli' => 'required|string|max:255',
            'total_harga' => 'required|integer',
            'id_user' => 'required|exists:users,id',
        ]);

        Penjualan::create([
            'tanggal_penjualan' => $request->tanggal_penjualan,
            'id_barang' => $request->id_barang,
            'nama_pembeli' => $request->nama_pembeli,
            'total_harga' => $request->total_harga,
            'id_user' => $request->id_user,
        ]);

        return redirect()->route( 'Penjualan.index')->with('success', 'Transaksi berhasil ditambahkan!');
    }


    public function cetak($id)
    {
        $penjualan = Penjualan::with(['barang', 'user'])->findOrFail($id);
        return view('home.Penjualan.struk', compact('penjualan'));
    }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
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

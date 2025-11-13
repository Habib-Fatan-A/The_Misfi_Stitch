<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Jenisbarang;

class JenisbarangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $Jenisbarang = Jenisbarang::all();
        return view('home.Jenisbarang.index', compact('Jenisbarang'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('home.Jenisbarang.tambah');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate(
            [
                'Jenisbarang' => 'required',

            ]
        );
        Jenisbarang::create([
            'Jenisbarang' => $request->Jenisbarang,

        ]);
        return redirect()->route('Jenisbarang.index');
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
        $Jenisbarang = Jenisbarang::find($id);
        return view('home.Jenisbarang.edit', compact('Jenisbarang'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate(
            [
            'Jenisbarang' => 'required',
            ]
        );

        $Jenisbarang = Jenisbarang::find($id);
        $Jenisbarang->update([
            'Jenisbarang' => $request->Jenisbarang,
        ]);

        return redirect()->route('Jenisbarang.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $User = User::all();
        return view('home.User.index', compact('User'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         return view('home.User.tambah');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        [
            'nama' => $request->nama,
            'email' => $request->email,
            'password' => $request->password,

        ];
        User::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'password' => $request->password,
        ]);
        return redirect()->route('User.index');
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
        $User = User::find($id);
        return view('home.User.edit', data: compact('User'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate(
            [
            'nama' => 'required|max:45',
            'email' => 'required',
            'password' => 'required',
            ]
        );

        $User = User::find($id);
        $User->update([
            'nama' => $request->nama,
            'email' => $request->email,
            'password' => $request->password,
        ]);

        return redirect()->route('User.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $User = User::find($id);
        $User->delete();
        return redirect()->route('User.index');
    }
}

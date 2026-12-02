<?php

namespace App\Http\Controllers;
use App\Models\Buku;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $bukus= Buku::all();
        return view('buku.index', compact('bukus'));

        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('buku.create');

        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'kode_buku'  => 'required|string|max:15|unique:bukus,kode_buku',
            'judul_buku' => 'required|string|max:150',
            'penulis'    => 'required|string|max:100',
            'stok'       => 'required|integer|min:1|max:100',
        ]);

        Buku::create([
            'kode_buku'  => $request->kode_buku,
            'judul_buku' => $request->judul_buku,
            'penulis'    => $request->penulis,
            'stok'       => $request->stok,
        ]);
        return redirect()->route('buku.index')
            ->with('success', 'Data buku berhasil ditambahkan.');
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $buku = Buku::findOrFail($id);
        return view('buku.show', compact('buku'));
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

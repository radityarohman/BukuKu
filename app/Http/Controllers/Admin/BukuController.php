<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\KategoriBuku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BukuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $buku = Buku::with('kategori_buku')->get();

        return view('admin.buku.index', compact('buku'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kategori = KategoriBuku::all();
        $buku = Buku::all();

        return view('admin.buku.create', compact('kategori', 'buku'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'kategori_buku_id' => 'required|exists:kategori_bukus,id',
            'judul_buku' => 'required|string|max:255',
            'penulis_buku' => 'required|string|max:255',
            'publisher_buku' => 'required|string',
            'tahun_rilis_buku' => 'required|integer',
            'stok_buku' => 'required|integer',
            'harga_buku' => 'required|numeric|min:0',
            'deskripsi_buku' => 'required|string',
            'cover_buku' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('cover_buku')) {
            $data['cover_buku'] = $request->file('cover_buku')->store('cover_buku', 'public');
        }

        Buku::create($data);

        return redirect()->route('admin.buku.index')->with('success', 'Buku berhasil ditambahkan');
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
        $buku = Buku::findOrFail($id);
        $kategori = KategoriBuku::all();

        return view('admin.buku.edit', compact('buku', 'kategori'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $data = $request->validate([
            'kategori_buku_id' => 'required|exists:kategori_bukus,id',
            'judul_buku' => 'required|string|max:255',
            'penulis_buku' => 'required|string|max:255',
            'publisher_buku' => 'required|string',
            'tahun_rilis_buku' => 'required|integer',
            'stok_buku' => 'required|integer',
            'harga_buku' => 'required|numeric|min:0',
            'deskripsi_buku' => 'required|string',
            'cover_buku' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // data yang ada di database
        $buku = Buku::findOrFail($id);

        // handle update buku
        if ($request->hasFile('cover_buku')) {
            if ($buku->cover_buku) {
                Storage::disk('public')->delete($buku->cover_buku);
            }

            $data['cover_buku'] = $request->file('cover_buku')->store('cover_buku', 'public');
        }

        $buku->update($data);

        return redirect()->route('admin.buku.index')->with('success', 'Buku berhasil diedit');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $buku = Buku::findOrFail($id);

        if ($buku->cover_buku) {
            Storage::disk('public')->delete($buku->cover_buku);
        }

        $buku->delete();

        return redirect()->route('admin.buku.index')->with('success', 'Buku berhasil dihapus');
    }
}

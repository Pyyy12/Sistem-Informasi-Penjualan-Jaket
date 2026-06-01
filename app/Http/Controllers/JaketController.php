<?php

namespace App\Http\Controllers;

use App\Models\Jaket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class JaketController extends Controller
{
    public function index()
    {
        $jakets = Jaket::orderBy('id', 'desc')->get();

        return view('jaket.index', compact('jakets'));
    }

    public function create()
    {
        return view('jaket.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_jaket' => 'required|unique:jakets,kode_jaket',
            'nama_jaket' => 'required',
            'kategori' => 'required',
            'ukuran' => 'required',
            'warna' => 'required',
            'stok' => 'required|integer|min:0',
            'harga' => 'required|numeric|min:0',
            'deskripsi' => 'nullable',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $gambar = null;

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $gambar = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/jaket'), $gambar);
        }

        Jaket::create([
            'kode_jaket' => $request->kode_jaket,
            'nama_jaket' => $request->nama_jaket,
            'kategori' => $request->kategori,
            'ukuran' => $request->ukuran,
            'warna' => $request->warna,
            'stok' => $request->stok,
            'harga' => $request->harga,
            'deskripsi' => $request->deskripsi,
            'gambar' => $gambar,
        ]);

        return redirect()->route('jaket.index')->with('success', 'Data jaket berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        $jaket = Jaket::findOrFail($id);

        return view('jaket.show', compact('jaket'));
    }

    public function edit(string $id)
    {
        $jaket = Jaket::findOrFail($id);

        return view('jaket.edit', compact('jaket'));
    }

    public function update(Request $request, string $id)
    {
        $jaket = Jaket::findOrFail($id);

        $request->validate([
            'kode_jaket' => 'required|unique:jakets,kode_jaket,' . $jaket->id,
            'nama_jaket' => 'required',
            'kategori' => 'required',
            'ukuran' => 'required',
            'warna' => 'required',
            'stok' => 'required|integer|min:0',
            'harga' => 'required|numeric|min:0',
            'deskripsi' => 'nullable',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $gambar = $jaket->gambar;

        if ($request->hasFile('gambar')) {
            if ($jaket->gambar && File::exists(public_path('uploads/jaket/' . $jaket->gambar))) {
                File::delete(public_path('uploads/jaket/' . $jaket->gambar));
            }

            $file = $request->file('gambar');
            $gambar = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/jaket'), $gambar);
        }

        $jaket->update([
            'kode_jaket' => $request->kode_jaket,
            'nama_jaket' => $request->nama_jaket,
            'kategori' => $request->kategori,
            'ukuran' => $request->ukuran,
            'warna' => $request->warna,
            'stok' => $request->stok,
            'harga' => $request->harga,
            'deskripsi' => $request->deskripsi,
            'gambar' => $gambar,
        ]);

        return redirect()->route('jaket.index')->with('success', 'Data jaket berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $jaket = Jaket::findOrFail($id);

        if ($jaket->gambar && File::exists(public_path('uploads/jaket/' . $jaket->gambar))) {
            File::delete(public_path('uploads/jaket/' . $jaket->gambar));
        }

        $jaket->delete();

        return redirect()->route('jaket.index')->with('success', 'Data jaket berhasil dihapus.');
    }
}
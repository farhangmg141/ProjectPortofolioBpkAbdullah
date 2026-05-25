<?php

namespace App\Http\Controllers;

use App\Models\Galeri;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GaleriController extends Controller
{
    /* =========================
       ADMIN
    ========================== */

    // 🔥 INI WAJIB ADA
    public function index()
    {
        $galeris = Galeri::latest()->get();
        return view('admin.galeri.index', compact('galeris'));
    }

    public function create()
    {
        return view('admin.galeri.create');
    }

   public function store(Request $request)
{
    $request->validate([
        'judul' => 'required|string|max:255',
        'deskripsi' => 'nullable|string',
        'gambar' => 'required|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    $gambar = $request->file('gambar')->store('galeri', 'public');

    Galeri::create([
        'judul' => $request->judul,
        'deskripsi' => $request->deskripsi,
        'gambar' => $gambar,
    ]);

    return redirect()->route('admin.galeri.index')
        ->with('success', 'Galeri berhasil ditambahkan');
}

    public function edit(Galeri $galeri)
    {
        return view('admin.galeri.edit', compact('galeri'));
    }

    public function update(Request $request, Galeri $galeri)
    {
        $request->validate([
            'judul' => 'required',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            Storage::disk('public')->delete($galeri->gambar);
            $gambar = $request->file('gambar')->store('galeri', 'public');
        } else {
            $gambar = $galeri->gambar;
        }

        $galeri->update([
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'gambar' => $gambar,
        ]);

        return redirect()->route('admin.galeri.index')
            ->with('success', 'Galeri berhasil diupdate');
    }

    public function destroy(Galeri $galeri)
    {
        Storage::disk('public')->delete($galeri->gambar);
        $galeri->delete();

        return back()->with('success', 'Galeri berhasil dihapus');
    }

    /* =========================
       USER
    ========================== */

    public function userIndex()
    {
        $galeris = Galeri::latest()->get();
        return view('pages.galeri', compact('galeris'));
    }
}

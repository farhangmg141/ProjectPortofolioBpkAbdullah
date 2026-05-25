<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BeritaController extends Controller
{
    /* =======================
        USER
    ========================*/
    public function userIndex()
    {
        $berita = Berita::latest()->get();
        return view('pages.berita', compact('berita'));
    }

    public function detail(Berita $beritum)
    {
        return view('pages.berita-detail', compact('beritum'));
    }

    /* =======================
        ADMIN
    ========================*/
    public function index()
    {
        $berita = Berita::latest()->get();
        return view('admin.berita.index', compact('berita'));
    }

    public function create()
    {
        return view('admin.berita.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul'   => 'required',
            'ringkas' => 'required',
            'foto'    => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        $data = $request->only('judul', 'ringkas');

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('berita', 'public');
        }

        Berita::create($data);

        return redirect()
            ->route('admin.berita.index')
            ->with('success', 'Berita berhasil ditambahkan');
    }

    public function edit(Berita $beritum)
    {
        return view('admin.berita.edit', compact('beritum'));
    }

    public function update(Request $request, Berita $beritum)
    {
        $request->validate([
            'judul'   => 'required',
            'ringkas' => 'required',
            'foto'    => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        $data = $request->only('judul', 'ringkas');

        if ($request->hasFile('foto')) {
            if ($beritum->foto) {
                Storage::disk('public')->delete($beritum->foto);
            }

            $data['foto'] = $request->file('foto')->store('berita', 'public');
        }

        $beritum->update($data);

        return redirect()
            ->route('admin.berita.index')
            ->with('success', 'Berita berhasil diupdate');
    }

    public function destroy(Berita $beritum)
    {
        if ($beritum->foto) {
            Storage::disk('public')->delete($beritum->foto);
        }

        $beritum->delete();

        return back()->with('success', 'Berita berhasil dihapus');
    }
}

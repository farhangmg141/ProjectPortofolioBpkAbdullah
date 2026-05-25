<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
  /* =========================
     USER
  ========================== */

  // Halaman kontak (user)
  public function index()
  {
    return view('pages.education');
  }

  // Simpan pesan dari user
  public function store(Request $request)
  {
    $data = $request->validate([
      'nama'   => ['required','string','max:120'],
      'email'  => ['required','email','max:160'],
      'hp'     => ['nullable','string','max:30'],
      'subjek' => ['nullable','string','max:160'],
      'pesan'  => ['required','string','max:2000'],
    ]);

    Contact::create($data);

    return back()->with('success', 'Terima kasih! Pesan Anda sudah terkirim.');
  }

  /* =========================
     ADMIN
  ========================== */

  // List pesan masuk (admin)
  public function adminIndex(Request $request)
  {
    $q = $request->query('q');

    $pesan = Contact::query()
      ->when($q, function ($query) use ($q) {
        $query->where('nama', 'like', "%{$q}%")
              ->orWhere('email', 'like', "%{$q}%")
              ->orWhere('subjek', 'like', "%{$q}%");
      })
      ->latest()
      ->paginate(15)
      ->withQueryString();

    return view('admin.pesan.index', compact('pesan', 'q'));
  }

  // Detail pesan (admin)
  public function adminShow(Contact $contact)
  {
    return view('admin.pesan.show', compact('contact'));
  }

  // Hapus pesan (admin)
  public function adminDestroy(Contact $contact)
  {
    $contact->delete();

    return redirect()
      ->route('admin.pesan.index')
      ->with('success', 'Pesan berhasil dihapus.');
  }
}

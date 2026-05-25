<?php

namespace App\Http\Controllers;
use App\Models\Berita;
use App\Models\Contact;
use Illuminate\Http\Request;

class GuestController extends Controller
{
    public function index()
    {
        // Berita terbaru (sesuaikan limit)
        $berita = Berita::latest()->take(6)->get();

        // Komentar/Aspirasi terbaru dari tabel contacts
        $comments = Contact::latest()->paginate(6);

        return view('pages.home', compact('berita', 'comments'));
    }

    /**
     * Halaman Tentang
     */
    public function tentang()
    {
        return view('pages.tentang');
    }

    /**
     * Halaman Berita
     */
    public function berita()
    {
        // Ambil berita terbaru dari database (paginate agar ringan)
        $berita = Berita::latest()->paginate(9);

        return view('pages.berita', compact('berita'));
    }

    /**
     * Halaman Galeri
     */
    public function galeri()
    {
        // Jika belum ada model Galeri, kirim array kosong agar view aman
        $galeris = [];

        return view('pages.galeri', compact('galeris'));
    }

    /**
     * Halaman Experience
     */
    public function experience()
    {
        $experience = [];

        return view('pages.experience', compact('experience'));
    }

    /**
     * Halaman Education
     */
    public function education()
    {
        $education = [];

        return view('pages.education', compact('education'));
    }

    /**
     * Halaman Skills
     */
    public function skills()
    {
        return view('pages.skills');
    }
}

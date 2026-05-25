<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Galeri;
use App\Models\Contact;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // ===== KPI =====
        $totalBerita  = Berita::count();
        $totalGaleri  = Galeri::count();
        $totalKontak  = Contact::count();

        // ===== Latest data =====
        $latestBerita = Berita::latest()->take(5)->get();
        $latestGaleri = Galeri::latest()->take(6)->get();
        $latestKontak = Contact::latest()->take(6)->get();

        // ===== Chart: last 7 days =====
        $labels = [];
        $beritaSeries = [];
        $galeriSeries = [];
        $kontakSeries = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);

            $labels[] = $date->format('d M');

            $beritaSeries[] = Berita::whereDate('created_at', $date)->count();
            $galeriSeries[] = Galeri::whereDate('created_at', $date)->count();
            $kontakSeries[] = Contact::whereDate('created_at', $date)->count();
        }

        return view('admin.dashboard.index', compact(
            'totalBerita',
            'totalGaleri',
            'totalKontak',
            'latestBerita',
            'latestGaleri',
            'latestKontak',
            'labels',
            'beritaSeries',
            'galeriSeries',
            'kontakSeries'
        ));
    }
}

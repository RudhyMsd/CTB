<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Agenda;
use App\Models\Berita;
use App\Models\DokumenPpid;
use App\Models\Galeri;
use App\Models\Kelurahan;
use App\Models\Layanan;
use App\Models\PesanMasuk;
use App\Models\SlideBanner;

class DashboardController extends Controller
{
    public function index()
    {
        $counts = [
            'berita' => Berita::count(),
            'layanan' => Layanan::count(),
            'slide_banner' => SlideBanner::count(),
            'kelurahan' => Kelurahan::count(),
            'galeri' => Galeri::count(),
            'agenda' => Agenda::count(),
            'dokumen_ppid' => DokumenPpid::count(),
            'pesan_masuk' => PesanMasuk::count(),
            'pesan_belum_dibaca' => PesanMasuk::where('is_read', false)->count(),
        ];

        $activities = ActivityLog::with('author')->latest()->limit(6)->get();

        return view('admin.dashboard', compact('counts', 'activities'));
    }
}
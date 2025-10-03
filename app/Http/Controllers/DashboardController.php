<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalReports  = Pengaduan::where('status', 'belum ditinjau')->count();
        $inReviewCount = Pengaduan::where('status', 'ditinjau')->count();
        $resolvedCount = Pengaduan::where('status', 'selesai')->count();

        $inReviewPct = $totalReports ? round(($inReviewCount / $totalReports) * 100) : 0;
        $resolvedPct = $totalReports ? round(($resolvedCount / $totalReports) * 100) : 0;

        $latestReports = Pengaduan::latest()
            ->take(5)
            ->get(['id','judul_aduan','nama_pelapor','status','created_at']);

        return view('dashboard', compact(
            'totalReports',
            'inReviewCount',
            'resolvedCount',
            'inReviewPct',
            'resolvedPct',
            'latestReports'
        ));
    }
}

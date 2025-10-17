<?php

namespace App\Http\Controllers;

use App\Models\DetailPengaduan;
use App\Models\Pengaduan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PengaduanController extends Controller
{
    public function index(Request $request)
    {
        $routeName = Route::currentRouteName();

        $status = match ($routeName) {
            'pengaduans.belum'    => 'belum ditinjau',
            'pengaduans.ditinjau' => 'ditinjau',
            'pengaduans.selesai'  => 'selesai',
            default               => null,
        };

        $q        = trim((string) $request->get('q'));
        $dateFrom = $request->get('date_from');
        $dateTo   = $request->get('date_to');

        $from = $dateFrom ? Carbon::parse($dateFrom)->startOfDay() : null;
        $to   = $dateTo   ? Carbon::parse($dateTo)->endOfDay()   : null;

        $query = Pengaduan::query()->latest();

        if ($status) {
            $query->where('status', $status);
        }

        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('judul_aduan', 'like', "%{$q}%")
                    ->orWhere('nama_pelapor', 'like', "%{$q}%");
            });
        }

        if ($from && $to) {
            $query->whereBetween('created_at', [$from, $to]);
        } elseif ($from) {
            $query->where('created_at', '>=', $from);
        } elseif ($to) {
            $query->where('created_at', '<=', $to);
        }

        $pengaduans = $query->paginate(10)->withQueryString();

        return view('pengaduans.index', [
            'pengaduans' => $pengaduans,
            'status'     => $status,
        ]);
    }

    public function show(Pengaduan $pengaduan)
    {
        return view('pengaduans.show', compact('pengaduan'));
    }

   public function confirm(Request $request, Pengaduan $pengaduan)
    {
        if (strtolower(trim((string) $pengaduan->status)) !== 'belum ditinjau') {
            return back()->with('status', 'Aduan tidak dalam status "belum ditinjau".');
        }
        $pengaduan->update(['status' => 'ditinjau']);
        DetailPengaduan::updateOrCreate(
            ['pengaduan_id' => $pengaduan->id],
            ['tgl_ditinjau' => now()->toDateString()]
        );

        $filename = sprintf(
            '%d_%s_%s.pdf',
            $pengaduan->id,
            Str::slug($pengaduan->nama_pelapor ?? 'pelapor'),
            Str::slug(Str::limit($pengaduan->judul_aduan ?? 'aduan', 60, ''))
        );

        $pdf = Pdf::loadView('pengaduans.print', ['pengaduan' => $pengaduan])->setPaper('a4');

        $path = 'reports/'.$filename; 
        Storage::disk('public')->put($path, $pdf->output());

        
        return redirect()
            ->route('pengaduans.show', $pengaduan)
            ->with('status', 'Aduan dikonfirmasi dan masuk status "ditinjau".')
            ->with('download_url', asset('storage/'.$path));
    }

    public function downloadPdf(Pengaduan $pengaduan)
    {
        $filename = sprintf(
            '%d_%s_%s.pdf',
            $pengaduan->id,
            Str::slug($pengaduan->nama_pelapor ?? 'pelapor'),
            Str::slug(Str::limit($pengaduan->judul_aduan ?? 'aduan', 60, ''))
        );

        // Ensure correct image path
        $pdf = Pdf::loadView('pengaduans.print', compact('pengaduan'))
            ->setPaper('a4')
            ->set_option('isHtml5ParserEnabled', true) 
            ->set_option('isPhpEnabled', true); 

        return $pdf->download($filename);
    }
}

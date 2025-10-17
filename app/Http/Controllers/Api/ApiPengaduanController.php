<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pengaduan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ApiPengaduanController extends Controller
{
    public function buatAduan(Request $request)
    {
        // Validasi input
        $request->validate([
            'judul_aduan' => 'required|string|max:200',
            'isi_aduan' => 'required|string',
            'lokasi_kejadian' => 'required|string|max:255',
            'tanggal_kejadian' => 'required|date',
            'nama_pelapor' => 'required|string|max:150',
            'no_telp_pelapor' => 'required|string|max:30',
            'user_id' => 'required|integer|exists:users,id',
            'bukti_aduan' => 'required|file|mimes:jpg,jpeg,png,pdf',
        ]);

        $file = $request->file('bukti_aduan');
        $fileName = time() . '_' . $file->getClientOriginalName(); 
        $filePath = $file->storeAs('asset/bukti_pengaduan', $fileName);

        // Simpan pengaduan ke database
        $pengaduan = new Pengaduan();
        $pengaduan->judul_aduan = $request->judul_aduan;
        $pengaduan->isi_aduan = $request->isi_aduan;
        $pengaduan->lokasi_kejadian = $request->lokasi_kejadian;
        $pengaduan->tanggal_kejadian = $request->tanggal_kejadian;
        $pengaduan->nama_pelapor = $request->nama_pelapor;
        $pengaduan->no_telp_pelapor = $request->no_telp_pelapor;
        $pengaduan->user_id = $request->user_id;
        $pengaduan->bukti_aduan = $filePath;
        $pengaduan->status = 'belum ditinjau';
        $pengaduan->save();

        return response()->json([
            'message' => 'Pengaduan berhasil diajukan',
            'data' => $pengaduan,
        ], 201);
    }

    public function getRiwayatPengaduan(Request $request)
    {    
        $userId = Auth::id(); 

        $pengaduans = Pengaduan::with('detailPengaduan')
            ->where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get();

        $pengaduans = $pengaduans->map(function($pengaduan) {
            if($pengaduan->bukti_aduan_url != null){
                $pengaduan->bukti_aduan_url = asset('storage/' . $pengaduan->bukti_aduan);
            }
            else{
                $pengaduan->bukti_aduan_url = null;
            }
            
            if ($pengaduan->detailPengaduan) {
                $pengaduan->tgl_ditinjau = $pengaduan->detailPengaduan->tgl_ditinjau;
                $pengaduan->tgl_selesai = $pengaduan->detailPengaduan->tgl_selesai;
            }
            return $pengaduan;
        });

        return response()->json($pengaduans);
    }

    public function updateStatusPengaduan($id)
    {
        $pengaduan = Pengaduan::findOrFail($id);
        $pengaduan->status = 'selesai';
        $pengaduan->save();

        return response()->json(['message' => 'Status pengaduan berhasil diperbarui']);
    }
}

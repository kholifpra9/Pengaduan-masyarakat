<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengaduan extends Model
{
    protected $table = 'pengaduans';
    protected $fillable = [
        'judul_aduan',
        'nama_pelapor',
        'no_telp_pelapor',
        'lokasi_kejadian',
        'tanggal_kejadian',
        'isi_aduan',
        'bukti_aduan',
        'status',
        'user_id',
    ];

    public function detailPengaduan()
    {
        return $this->hasOne(DetailPengaduan::class);
    }
}

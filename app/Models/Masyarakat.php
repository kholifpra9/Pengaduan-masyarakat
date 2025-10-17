<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Masyarakat extends Model
{
    protected $fillable = [
        'nik','nama','alamat','tgl_lahir','jenis_kelamin','pekerjaan','user_id'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jemaat extends Model
{
   protected $fillable = ['NIK','nama_jemaat','alamat','wilayah','jumlah_part','nik'];

public function jadwalParts()
    {
        return $this->hasMany(JadwalPart::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JadwalPart extends Model
{
    protected $table = 'jadwal_parts';

    protected $fillable = ['jemaat_id','pelayan_firman_id','pendamping_id','tanggal','hari','status'];

    // Relasi ke Jemaat
    public function jemaat()
    {
        return $this->belongsTo(Jemaat::class);
    }

    // Relasi ke Pelayan Firman
    public function pelayanFirman()
    {
        return $this->belongsTo(PelayanFirman::class);
    }

    // Relasi ke Pendamping
    public function pendamping()
    {
        return $this->belongsTo(Pendamping::class);
    }
}
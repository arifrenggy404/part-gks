<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfilGereja extends Model
{
    protected $fillable = [
        'nama_gereja',
        'alamat',
        'sejarah',
        'visi',
        'misi',
        'foto_gereja'
    ];
}

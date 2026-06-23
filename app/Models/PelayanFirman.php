<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PelayanFirman extends Model
{
    protected $table = 'pelayan_firmans';

    protected $fillable = ['nama','no_hp' ];

    public function jadwalParts()
    {
        return $this->hasMany(JadwalPart::class);
    }
}
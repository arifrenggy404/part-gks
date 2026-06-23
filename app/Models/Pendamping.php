<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pendamping extends Model
{
    protected $fillable = ['nama','no_hp'];

public function jadwalParts()
    {
        return $this->hasMany(JadwalPart::class);
    }
}

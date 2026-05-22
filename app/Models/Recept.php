<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Recept extends Model
{
    use HasFactory;

    protected $table = 'receptek';

    protected $fillable = [
        'nev',
        'kat_id',
        'kep_eleresi_ut',
        'leiras'
    ];

    public function kategoria()
    {
        return $this->belongsTo(Kategoria::class, 'kat_id');
    }
}
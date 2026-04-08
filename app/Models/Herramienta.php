<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Herramienta extends Model
{
    /** @use HasFactory<\Database\Factories\HerramientaFactory> */
    use HasFactory;

    protected $fillable = [
        'nombre',
        'descripcion',
    ];
}

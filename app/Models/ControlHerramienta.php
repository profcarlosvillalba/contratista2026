<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ControlHerramienta extends Model
{
    /** @use HasFactory<\Database\Factories\HerramientaTrabajadorFactory> */
    use HasFactory;
    protected $fillable = [
        'trabajador_id',
        'herramienta_id',
        'tiene',
        'observacion',
        'fecha_control',
    ];
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Empleado;

class EmpleadoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Empleado::create([
            'nombre' => 'Francisco',
            'apellido' => 'Sosa'
        ]);

        Empleado::create([
            'nombre' => 'Oscar',
            'apellido' => 'Martinez'
        ]);

        Empleado::create([
            'nombre' => 'Hugo',
            'apellido' => 'Neriz'
        ]);

        Empleado::create([
            'nombre' => 'Augusto',
            'apellido' => 'Santander'
        ]);
    }
}

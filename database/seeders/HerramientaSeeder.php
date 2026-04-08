<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Herramienta;

class HerramientaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Herramienta::create([
            'nombre' => 'Crimpadora',
            'descripcion' => 'Herramienta utilizada para unir cables mediante la compresión de conectores.'
        ]);

        Herramienta::create([
            'nombre' => 'Pelacables',
            'descripcion' => 'Herramienta utilizada para quitar el aislamiento de los cables eléctricos.'
        ]);

        Herramienta::create([
            'nombre' => 'Sacatrampas',
            'descripcion' => 'Herramienta utilizada para extraer trampas de cables o alambres.'
        ]);

        Herramienta::create([
            'nombre' => 'Detector de tensión',
            'descripcion' => 'Herramienta utilizada para detectar la presencia de tensión eléctrica en un circuito o cable.'
        ]);

        Herramienta::create([
            'nombre' => 'Martillo',
            'descripcion' => 'Herramienta utilizada para golpear objetos, como clavos o piezas de metal.'
        ]);

        Herramienta::create([
            'nombre' => 'Pinza',
            'descripcion' => 'Herramienta utilizada para sujetar, doblar o cortar cables y alambres.'
        ]);

        Herramienta::create([
            'nombre' => 'Alicate',
            'descripcion' => 'Herramienta utilizada para sujetar, doblar o cortar cables y alambres.'
        ]);

        Herramienta::create([
            'nombre' => 'Llave 7/16',
            'descripcion' => 'Herramienta utilizada para apretar o aflojar tuercas y pernos de tamaño 7/16 pulgadas.'
        ]);

        Herramienta::create([
            'nombre' => 'destornillador plano',
            'descripcion' => 'Herramienta utilizada para aflojar o apretar tornillos de cabeza plana.'
        ]);

        Herramienta::create([
            'nombre' => 'destornillador Phillips',
            'descripcion' => 'Herramienta utilizada para aflojar o apretar tornillos de cabeza Phillips.    '
        ]);

        Herramienta::create([
            'nombre' => 'cuter',
            'descripcion' => 'Herramienta utilizada para cortar materiales como cables, alambres o aislamiento.'
        ]);

        Herramienta::create([
            'nombre' => 'crimpadora rj45',
            'descripcion' => 'Herramienta utilizada para unir cables de red mediante la compresión de conectores RJ45.'
        ]);

        Herramienta::create([
            'nombre' => 'casco',
            'descripcion' => 'Equipo de protección personal utilizado para proteger la cabeza de posibles impactos o caídas.'
        ]);

        Herramienta::create([
            'nombre' => 'mentonera',
            'descripcion' => 'Equipo de protección personal utilizado para proteger la mandíbula y el cuello de posibles impactos o caídas.'
        ]);

        Herramienta::create([
            'nombre' => 'cinturon',
            'descripcion' => 'Equipo de protección personal utilizado para sujetar al empleado a un punto de anclaje y prevenir caídas desde alturas.'
        ]);

        Herramienta::create([
            'nombre' => 'guantes dialecticos',
            'descripcion' => 'Equipo de protección personal utilizado para proteger las manos de posibles descargas eléctricas.'
        ]);

        Herramienta::create([
            'nombre' => 'guantes de uso general',
            'descripcion' => 'Equipo de protección personal utilizado para proteger las manos de cortes, abrasiones y otros riesgos laborales.'
        ]);

        Herramienta::create([
            'nombre' => 'anteojos',
            'descripcion' => 'Equipo de protección personal utilizado para proteger los ojos de posibles impactos, partículas o sustancias químicas.'
        ]);

        Herramienta::create([
            'nombre' => 'faja lumbar',
            'descripcion' => 'Equipo de protección personal utilizado para brindar soporte a la zona lumbar y prevenir lesiones en la espalda al levantar objetos pesados o realizar movimientos repetitivos.'
        ]);

        Herramienta::create([
            'nombre' => 'chaleco reflectivo',
            'descripcion' => 'Equipo de protección personal utilizado para mejorar la visibilidad en condiciones de poca luz o bajo el sol.'    
        ]);
        Herramienta::create([
            'nombre' => 'mameluco',
            'descripcion' => 'Equipo de protección personal utilizado para proteger el cuerpo de posibles riesgos laborales, como salpicaduras, cortes o abrasiones.'
        ]);

        Herramienta::create([
            'nombre' => 'antiparra',
            'descripcion' => 'Equipo de protección personal utilizado para proteger la cabeza de posibles impactos o caídas.'
        ]);

        Herramienta::create([
            'nombre' => 'protector facial',
            'descripcion' => 'Equipo de protección personal utilizado para proteger el rostro de posibles impactos, partículas o sustancias químicas.'
        ]);
    }
}

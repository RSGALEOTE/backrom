<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Subtema;
use App\Models\Contenido;

class ContenidoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Buscamos el subtema '¿Qué es una variable?' que creamos en EjerciciosSeeder.
        $subtema = Subtema::where('titulo', '¿Qué es una variable?')->first();

        // Si el subtema existe, creamos contenido para él.
        // Usamos firstOrCreate para no duplicar contenido si el seeder se ejecuta múltiples veces.
        if ($subtema) {
            Contenido::firstOrCreate(
                [
                    'subtema_id' => $subtema->id,
                    'titulo' => 'Introducción a las Variables'
                ],
                [
                    'cuerpo' => 'Una variable es un concepto fundamental en programación. Imagina que es una caja donde puedes guardar un dato o un valor. Esta caja tiene un nombre único que nos permite acceder al valor que contiene cuando lo necesitemos.',
                    'tipo_contenido' => 'TEXTO',
                ]
            );

            Contenido::firstOrCreate(
                [
                    'subtema_id' => $subtema->id,
                    'titulo' => 'Analogía de la Vida Real'
                ],
                [
                    'cuerpo' => 'Piensa en los contactos de tu teléfono. El nombre de una persona ("Juan Pérez") es el nombre de la variable, y su número de teléfono (555-1234) es el valor almacenado. Cuando quieres llamar a Juan, buscas su nombre, no tienes que memorizar su número.',
                    'tipo_contenido' => 'TEXTO',
                ]
            );
        }
    }
}

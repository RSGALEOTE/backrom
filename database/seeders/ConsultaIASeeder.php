<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Ejercicio;
use App\Models\ConsultaIA;

class ConsultaIASeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Obtenemos el usuario 'Estudiante'
        $estudiante = User::where('email', 'estudiante@example.com')->first();
        
        // Obtenemos uno de los ejercicios que creamos
        $ejercicio = Ejercicio::where('titulo', 'Concepto de Variable')->first();

        // Si ambos existen, creamos un registro de consulta.
        // Usamos firstOrCreate para evitar duplicados.
        if ($estudiante && $ejercicio) {
            ConsultaIA::firstOrCreate(
                [
                    'usuario_id' => $estudiante->id,
                    'ejercicio_id' => $ejercicio->id,
                    'pregunta' => 'No entiendo por qué la respuesta es "memoria" y no "disco". ¿Cuál es la diferencia en este contexto?',
                ],
                [
                    'respuesta_ia' => 'La diferencia clave es la velocidad y el propósito. La memoria (RAM) es volátil y súper rápida, usada para almacenar datos que los programas necesitan activamente, como las variables. El disco duro es para almacenamiento a largo plazo y es mucho más lento. En programación, las variables viven en la memoria.',
                    'retroalimentacion' => 'Buena pregunta. Es importante distinguir entre almacenamiento temporal (memoria) y permanente (disco).',
                    'tipo' => 'duda',
                    'es_correcto' => null, // No aplica para una duda general
                ]
            );
        }
    }
}

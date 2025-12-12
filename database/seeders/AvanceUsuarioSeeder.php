<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Subtema;
use App\Models\AvanceUsuario;

class AvanceUsuarioSeeder extends Seeder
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
        
        // Obtenemos el subtema '¿Qué es una variable?'
        $subtema = Subtema::where('titulo', '¿Qué es una variable?')->first();

        // Si ambos existen, creamos un registro de avance.
        // Usamos firstOrCreate para evitar violar la restricción unique(usuario_id, subtema_id).
        if ($estudiante && $subtema) {
            AvanceUsuario::firstOrCreate(
                [
                    'usuario_id' => $estudiante->id,
                    'subtema_id' => $subtema->id,
                ],
                [
                    'completado' => true,
                    'fecha_completado' => now(),
                    'puntacion' => 85,
                    'notas' => 'El estudiante parece haber comprendido el concepto básico de variables, pero necesita repasar la diferencia entre declaración e inicialización.',
                ]
            );
        }
    }
}

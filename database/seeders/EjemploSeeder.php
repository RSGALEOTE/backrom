<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Subtema;
use App\Models\Ejemplo;

class EjemploSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Buscamos el subtema '¿Qué es una variable?'
        $subtema = Subtema::where('titulo', '¿Qué es una variable?')->first();

        // Si el subtema existe, creamos ejemplos para él.
        // Usamos firstOrCreate para evitar duplicados.
        if ($subtema) {
            Ejemplo::firstOrCreate(
                [
                    'subtema_id' => $subtema->id,
                    'titulo' => 'Ejemplo en Python: Variable numérica'
                ],
                [
                    'cuerpo' => "```python\n# Declaramos una variable llamada 'edad' y le asignamos un valor.\nedad = 25\n# Ahora podemos usar la variable para mostrar el valor.\nprint(f'La edad es: {edad}')\n```"
                ]
            );

            Ejemplo::firstOrCreate(
                [
                    'subtema_id' => $subtema->id,
                    'titulo' => 'Ejemplo en JavaScript: Variable de texto (string)'
                ],
                [
                    'cuerpo' => "```javascript\n// Declaramos una variable llamada 'saludo'.\nlet saludo = 'Hola, mundo!';\n// La mostramos en la consola.\nconsole.log(saludo);\n```"
                ]
            );
        }
    }
}

<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Usamos firstOrCreate para no duplicar usuarios si ya existen.
        // Esto es importante porque mencionaste que ya tienes datos en la BD.

        // Usuario Administrador
        User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'nombre' => 'Administrador',
                'contrasena_hash' => Hash::make('password'), // Cambia 'password' por una contraseña segura
                'rol' => 'administrador',
            ]
        );

        // Usuario Estudiante
        User::firstOrCreate(
            ['email' => 'estudiante@example.com'],
            [
                'nombre' => 'Estudiante',
                'contrasena_hash' => Hash::make('password'), // Cambia 'password' por una contraseña segura
                'rol' => 'estudiante',
            ]
        );

        // Llamamos a los otros seeders.
        // El orden es importante para mantener la consistencia de los datos.
        $this->call([
            EjerciciosSeeder::class,
            // Los siguientes seeders se crearán a continuación.
            ContenidoSeeder::class,
            EjemploSeeder::class,
            AvanceUsuarioSeeder::class,
            ConsultaIASeeder::class,
        ]);
    }
}

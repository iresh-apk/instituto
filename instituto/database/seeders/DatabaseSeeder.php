<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Alumno;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@instituto.com',
            'password' => bcrypt('password'),
        ]);

        // Crear alumnos de ejemplo
        Alumno::create([
            'nombre' => 'Juan',
            'apellidos' => 'García López',
            'email' => 'juan.garcia@ejemplo.com',
            'dni' => '12345678A',
            'f_nac' => '2000-05-15',
        ]);

        Alumno::create([
            'nombre' => 'María',
            'apellidos' => 'Martínez Ruiz',
            'email' => 'maria.martinez@ejemplo.com',
            'dni' => '87654321B',
            'f_nac' => '2001-03-22',
        ]);

        Alumno::create([
            'nombre' => 'Carlos',
            'apellidos' => 'Fernández Sánchez',
            'email' => 'carlos.fernandez@ejemplo.com',
            'dni' => '11223344C',
            'f_nac' => '1999-11-08',
        ]);
    }
}

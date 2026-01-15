<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Alumno;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Primero crear los roles
        $this->call(RolesTableSeeder::class);

        // Usuario Admin
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@instituto.com',
            'password' => bcrypt('password'),
        ]);
        $admin->assignRole('admin');

        // Usuario Profesor
        $teacher = User::create([
            'name' => 'Profesor Pedro',
            'email' => 'profesor@instituto.com',
            'password' => bcrypt('password'),
        ]);
        $teacher->assignRole('teacher');

        // Usuario Estudiante
        $student = User::create([
            'name' => 'Estudiante Maria',
            'email' => 'estudiante@instituto.com',
            'password' => bcrypt('password'),
        ]);
        $student->assignRole('student');

        // Alumnos de prueba (como en el mockup)
        Alumno::create([
            'nombre' => 'D. Alex',
            'apellidos' => 'Granado',
            'email' => 'patricia71@example.net',
            'dni' => '75761425-T',
            'f_nac' => '2009-11-30',
        ]);

        Alumno::create([
            'nombre' => 'Jesus',
            'apellidos' => 'Baca',
            'email' => 'marcos53@example.com',
            'dni' => '14946918-T',
            'f_nac' => '2020-02-04',
        ]);

        Alumno::create([
            'nombre' => 'Vera',
            'apellidos' => 'Saez',
            'email' => 'martos.biel@example.com',
            'dni' => '25180305-C',
            'f_nac' => '1981-07-02',
        ]);

        Alumno::create([
            'nombre' => 'Iker',
            'apellidos' => 'Sepulveda',
            'email' => 'rocio02@example.org',
            'dni' => '74860851-Z',
            'f_nac' => '2005-01-12',
        ]);

        Alumno::create([
            'nombre' => 'Dr. Nicolas',
            'apellidos' => 'Negron',
            'email' => 'salvador.eduardo@example.org',
            'dni' => '34775437-N',
            'f_nac' => '1978-06-02',
        ]);
    }
}



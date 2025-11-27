<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // [IMPORTANTE] Asegurarse de que esta línea esté presente:
        \Illuminate\Support\Facades\DB::table('users')->delete(); 

        // Creamos el usuario Administrador con ID 1
        User::create([
            'id' => 1, 
            'name' => 'Admin Principal',
            'email' => 'admin@urbanizapro.com',
            'password' => Hash::make('password'), 
        ]);
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         
        User::updateOrCreate(
            ['email' => 'admin@miapp.com'], // identificador único
    [
        'name' => 'Administrador',
        'email' => 'admin@miapp.com',
        'password' => Hash::make('admin1234'),
        'role' => 'admin',
        'document_number' => '0000000000', // 👈 dale un valor por defecto
    ]
        );
    }
    
}

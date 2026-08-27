<?php

namespace Database\Seeders;

use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $clientes = [
            ['name' => 'Carlos García', 'email' => 'cliente1@demo.com'],
            ['name' => 'María López', 'email' => 'cliente2@demo.com'],
            ['name' => 'Pedro Martínez', 'email' => 'cliente3@demo.com'],
            ['name' => 'Ana Fernández', 'email' => 'cliente4@demo.com'],
            ['name' => 'Luis Rodríguez', 'email' => 'cliente5@demo.com'],
            ['name' => 'Sofía González', 'email' => 'cliente6@demo.com'],
            ['name' => 'Diego Hernández', 'email' => 'cliente7@demo.com'],
            ['name' => 'Laura Pérez', 'email' => 'cliente8@demo.com'],
            ['name' => 'Javier Sánchez', 'email' => 'cliente9@demo.com'],
            ['name' => 'Valentina Ruiz', 'email' => 'cliente10@demo.com'],
        ];

        $role = Role::firstOrCreate(['name' => 'cliente']);

        foreach ($clientes as $cliente) {
            $user = User::firstOrCreate(
                ['email' => $cliente['email']],
                [
                    'name' => $cliente['name'],
                    'password' => bcrypt('password'),
                    'email_verified_at' => now(),
                ]
            );
            $user->assignRole('cliente');
        }

        $this->command->info('10 clientes demo creados correctamente');
    }
}

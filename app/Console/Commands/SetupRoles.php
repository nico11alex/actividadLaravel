<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class SetupRoles extends Command
{
    protected $signature = 'app:setup-roles';
    protected $description = 'Setup roles for users';

    public function handle(): int
    {
        // Crear los roles si no existen
        $adminRole = \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'admin']);
        $userRole = \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'user']);

        $this->info('✓ Roles creados exitosamente');

        // Asignar rol admin al usuario con email admin@example.com
        $adminUser = User::where('email', 'admin@example.com')->first();
        if ($adminUser && !$adminUser->hasRole('admin')) {
            $adminUser->assignRole('admin');
            $this->info("✓ Rol 'admin' asignado a {$adminUser->email}");
        } else if (!$adminUser) {
            $this->warn("✗ No se encontró usuario con email admin@example.com");
        }

        // Asignar rol user a otros usuarios
        User::where('email', '!=', 'admin@example.com')->each(function ($user) {
            if (!$user->hasRole('user')) {
                $user->assignRole('user');
            }
        });

        $this->info('✓ Roles asignados a todos los usuarios');
        return Command::SUCCESS;
    }
}

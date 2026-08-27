<?php

namespace Database\Seeders;

use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Database\Seeder;

class CreateAdminSeeder extends Seeder
{
    public function run()
    {
        
        $permisos_admin = ['gestionar_usuarios', 'ver_ganancias'];
        $permisos_cliente = ['comprar', 'ver_carrito','editar_compra','eliminar_compra'];

        foreach (array_merge($permisos_admin, $permisos_cliente) as $permiso) {
            Permission::firstOrCreate(['name' => $permiso]);
        }

        $admin = Role::firstOrCreate(['name' => 'admin']);
        $admin->syncPermissions($permisos_admin); 

        $cliente = Role::firstOrCreate(['name' => 'cliente']);
        $cliente->syncPermissions($permisos_cliente);

        $user = User::firstOrCreate(
            ['email' => 'rodriguezvillotanicolas@gmail.com'],
            [
                'name' => 'Admin',
                'password' => bcrypt('123456789'),
            ]
        );
        $user->assignRole('admin');

        $this->command->info('Roles y admin creados correctamente');
    }
}
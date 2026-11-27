<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolPermisoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        
        // ✅ Resetear caché de permisos
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // === PERMISOS — solo si no existen ===
        $permisos = [
            'ver calculadora',
            'usar calculadora',
            'ver compraMayor',
            'crear compraMayor',
            'editar compraMayor',
            'eliminar compraMayor',
            'ver lista compras',
        ];

        foreach ($permisos as $nombre) {
            Permission::firstOrCreate(['name' => $nombre]); // ✅ No duplica
        }

        // === ROLES — solo si no existen ===
        $admin = Role::firstOrCreate(['name' => 'administrador']);
        $admin->syncPermissions(Permission::all()); // ✅ Asignar todos los permisos

        $operadorTotal = Role::firstOrCreate(['name' => 'operador_completo']);
        $operadorTotal->syncPermissions([
            'ver calculadora', 'usar calculadora',
            'ver compraMayor', 'crear compraMayor', 'editar compraMayor', 'eliminar compraMayor', 'ver lista compras'
        ]);

        $soloCalculadora = Role::firstOrCreate(['name' => 'operador_calculadora']);
        $soloCalculadora->syncPermissions(['ver calculadora', 'usar calculadora']);

        $soloCompras = Role::firstOrCreate(['name' => 'operador_compras']);
        $soloCompras->syncPermissions([
            'ver compraMayor', 'crear compraMayor', 'editar compraMayor', 'ver lista compras'
        ]);

        // === Asignar rol a tu usuario ===
        $usuario = \App\Models\User::where('email', 'tu_correo@ejemplo.com')->first();
        if ($usuario && !$usuario->hasRole('administrador')) {
            $usuario->assignRole('administrador');
        }
    }
}

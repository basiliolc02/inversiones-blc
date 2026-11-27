<?php

namespace App\Http\Controllers;

use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    // Lista de usuarios con sus roles
    public function indexUsuarios()
    {
        $usuarios = User::with('roles')->latest()->get();
        $roles = Role::all();
        return view('admin.usuarios', compact('usuarios', 'roles'));
    }

    // Formulario editar rol y permisos de usuario
    public function editarUsuario(User $user)
    {
        $roles = Role::all();
        $permisos = Permission::all()->groupBy('name');
        $rolesAsignados = $user->getRoleNames()->toArray();
        $permisosDirectos = $user->getDirectPermissions()->pluck('name')->toArray();

        return view('admin.editar-usuario', compact('user', 'roles', 'permisos', 'rolesAsignados', 'permisosDirectos'));
    }

    // Guardar cambios
    public function actualizarUsuario(Request $request, User $user)
    {
        $request->validate([
            'roles' => 'array',
            'permisos' => 'array',
        ]);

        // Asignar roles
        $user->syncRoles($request->roles ?? []);

        // Asignar permisos directos
        $user->syncPermissions($request->permisos ?? []);

        return redirect()->route('admin.usuarios.index')
            ->with('mensaje', "✅ Usuario {$user->name} actualizado correctamente");
    }

    // Listar roles y permisos
    public function indexPermisos()
    {
        $roles = Role::with('permissions')->get();
        $permisos = Permission::all();
        return view('admin.permisos', compact('roles', 'permisos'));
    }

    // Editar permisos de un rol
    public function editarRolesPermisos(Role $role)
    {
        $permisos = Permission::all();
        $permisosAsignados = $role->permissions->pluck('name')->toArray();
        return view('admin.editar-rol-permisos', compact('role', 'permisos', 'permisosAsignados'));
    }

    // Actualizar permisos del rol
    public function actualizarRolesPermisos(Request $request, Role $role)
    {
        $request->validate([
            'permisos' => 'array',
        ]);

        $role->syncPermissions($request->permisos ?? []);

        return redirect()->route('admin.permisos.index')
            ->with('mensaje', "✅ Permisos del rol '{$role->name}' actualizados");
    }

    public function crearRol()
    {
        $permisos = Permission::all();

        return view('admin.crear-rol', compact('permisos'));
    }

    public function guardarRol(Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:roles,name|min:3',
            'guard_name' => 'required|in:web,api',
            'permisos' => 'array',
        ]);

        // Crear el rol
        $rol = Role::create([
            'name' => $request->name,
            'guard_name' => $request->guard_name ?? 'web',
        ]);

        // Asignar permisos seleccionados
        if ($request->has('permisos')) {
            $rol->syncPermissions($request->permisos);
        }

        return redirect()->route('admin.usuarios.index')
            ->with('exito', "Rol **{$rol->name}** creado correctamente.");
    }

    // Mostrar formulario de creación de permiso
    public function crearPermiso()
    {
       // $roles = Role::all();
        return view('admin.crear-permiso');
    }

    // Guardar nuevo permiso
    public function guardarPermiso(Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:permissions,name|min:3',
            'guard_name' => 'required|in:web,api',
        ]);

        Permission::create([
            'name' => $request->name,
            'guard_name' => $request->guard_name,
        ]);

        return redirect()->route('admin.permisos.index')
            ->with('exito', "✅ Permiso **{$request->name}** creado correctamente.");
    }
}

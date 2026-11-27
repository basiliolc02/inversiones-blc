<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UsuarioController extends Controller
{
    // Solo administrador accede a todo
    public function __construct()
    {
        $this->middleware('permission:administrar usuarios');
    }

    // Lista de usuarios
    public function index()
    {
        $usuarios = User::with('roles')->get();
        return view('usuario.index', compact('usuarios'));
    }

    // Formulario crear
    public function create()
    {
        $roles = \Spatie\Permission\Models\Role::pluck('name', 'name');
        return view('usuario.create', compact('roles'));
    }

    // Guardar nuevo
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'rol'      => 'required|exists:roles,name',
        ]);

        $usuario = User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        $usuario->assignRole($validated['rol']);

        return redirect()->route('usuarios.index')
            ->with('success', 'Usuario creado correctamente');
    }

    // Formulario editar
    public function edit(User $usuario)
    {
        $roles = \Spatie\Permission\Models\Role::pluck('name', 'name');
        return view('usuario.edit', compact('usuario', 'roles'));
    }

    // Actualizar
    public function update(Request $request, User $usuario)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email,'.$usuario->id,
            'password' => 'nullable|string|min:6',
            'rol'      => 'required|exists:roles,name',
        ]);

        $datos = [
            'name'  => $validated['name'],
            'email' => $validated['email'],
        ];

        if ($validated['password']) {
            $datos['password'] = Hash::make($validated['password']);
        }

        $usuario->update($datos);

        // Sincronizar rol
        $usuario->syncRoles([$validated['rol']]);

        return redirect()->route('usuarios.index')
            ->with('success', 'Usuario actualizado');
    }

    // Eliminar
    public function destroy(User $usuario)
    {
        // Evitar que se elimine a sí mismo
        if (Auth::id() === $usuario->id) {
            return redirect()->route('usuarios.index')
                ->with('error', 'No puedes eliminar tu propio usuario');
        }

        $usuario->delete();

        return redirect()->route('usuarios.index')
            ->with('success', 'Usuario eliminado');
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class ClienteController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    public function index()
    {
        $clientes = Cliente::where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('clientes.index', compact('clientes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombres' => 'required|string|max:255',
            'dni' => 'required|string|max:12|unique:clientes,dni',
            'telefono' => 'required|string|max:20',
        ]);

        Cliente::create($validated + ['user_id' => Auth::id()]);

        return back()->with('mensaje', '✅ Cliente registrado correctamente');
    }

    public function update(Request $request, Cliente $cliente)
    {
        //$this->authorize('update', $cliente);
        if ($cliente->user_id !== Auth::id()) abort(403);

        $validated = $request->validate([
            'nombres' => 'required|string|max:255',
            'dni' => 'required|string|max:12|unique:clientes,dni,' . $cliente->id,
            'telefono' => 'required|string|max:20',
        ]);

        $cliente->update($validated);

        return back()->with('mensaje', '✅ Cliente actualizado correctamente');
    }
}
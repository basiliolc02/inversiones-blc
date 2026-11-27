<?php

namespace App\Http\Controllers;

use App\Models\Onza;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Cliente;

class calcularController extends Controller
{
    // Solo usuarios autenticados pueden acceder
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        // ✅ Último registro del usuario conectado
        $ultimo = Onza::where('user_id', Auth::id())
            ->latest()
            ->first();
        $clientes = Cliente::where('user_id', Auth::id())
            ->orderBy('nombres')
            ->get();

        return view('calcular.index', compact('ultimo','clientes'));
    }

    // Guardar valores del formulario
    public function guardar(Request $request)
    {
        // ✅ Validar los datos que vienen de la vista
        $datos = $request->validate([
            'onza'      => 'required|numeric',
            'dolar'     => 'required|numeric',
            'descuento' => 'required|numeric',
        ]);

        // ✅ Agregar el usuario conectado
        $datos['user_id'] = Auth::id();


        // ✅ Actualiza el registro más reciente o crea uno nuevo
        Onza::updateOrCreate(
            ['user_id' => Auth::id()], // Buscar por usuario
            $datos
        );

        return response()->json(['mensaje' => 'Actualizado ✅']);
        // ✅ Guardar — formula se llena sola con 31.1035
        //Onza::create($datos);

        //return back()->with('mensaje', '✅ Valores guardados correctamente');
    }
    
}

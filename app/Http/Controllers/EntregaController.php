<?php

namespace App\Http\Controllers;

use App\Models\Entrega;
use App\Models\Compra;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EntregaController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    public function index()
    {
        $entregas = Entrega::where('user_id', Auth::id())
            ->with('compras') // ✅ Cargar las compras relacionadas
            ->latest('fecha_abierta')
            ->paginate(15);

        return view('entregas.index', compact('entregas'));
    }


    // Mostrar formulario de creación
    public function crear()
    {
        // Compras SIN entrega, con pesoR lleno, y no cerradas
        $compras = Compra::where('user_id', Auth::id())
            ->whereNull('entrega_id')
            ->whereNotNull('pesoR')
            ->where('estado', '!=', 'cerrado')
            ->latest('fecha_operacion')
            ->get();

        return view('entregas.crear', compact('compras'));
    }

    // Guardar la nueva entrega
    public function guardar(Request $request)
    {
        $request->validate([
            'fecha_abierta' => 'required|date',
            'obs' => 'nullable|string|max:500',
            'compras_seleccionadas' => 'required|array|min:1',
            'compras_seleccionadas.*' => 'exists:compras,id',
        ]);

        // ✅ Calcular totales
        $compras = Compra::whereIn('id', $request->compras_seleccionadas)->get();
        $sumaTotal = $compras->sum('total_compra');
        $sumaPesoR = $compras->sum('pesoR');

        // ✅ Crear la entrega
        $entrega = Entrega::create([
            'fecha_abierta' => $request->fecha_abierta,
            'inversion' => $sumaTotal,
            'pesoE' => $sumaPesoR,
            'ley' => $compras->avg('ley'), // Promedio de ley de las compras
            'obs' => $request->obs,
            'estado' => 'entregado',
            'user_id' => Auth::id(),
        ]);

        // ✅ Actualizar cada compra: asignar entrega_id y cambiar estado
        Compra::whereIn('id', $request->compras_seleccionadas)
            ->update([
                'entrega_id' => $entrega->id,
                'estado' => 'entregado',
            ]);

        return redirect()->route('entregas.ver', $entrega)
            ->with('mensaje', "✅ Entrega creada — Inversión: S/. " . number_format($sumaTotal, 2) . " | Peso Total: " . number_format($sumaPesoR, 2));
    }

    public function store(Request $request)
    {
        //dd($request);
        $validated = $request->validate([
            'pesoF' => 'required|numeric|min:0.01',
            'ley' => 'required|numeric|min:0.01',
            'venta' => 'required|numeric|min:0.01',
        ]);

        Entrega::create($validated + ['user_id' => Auth::id()]);

        return back()->with('mensaje', '✅ Entrega registrado correctamente');
    }

    public function update(Request $request, Entrega $entrega)
    {
        //dd($entrega);
        //dd($request->all());
        
        if ($entrega->user_id !== Auth::id()) abort(403);

        $validated = $request->validate([
            'pesoF' => 'required|numeric',
            'ley' => 'required|numeric',
            'venta' => 'required|numeric',
        ]);
        // ✅ Calcula ganancia correctamente
        $validated['ganancia'] = $validated['venta'] - $entrega->inversion;

        $entrega->update($validated);

        return back()->with('mensajeEditar', '✅ Entrega actualizado correctamente');
    }

    // Ver detalle de una entrega
    public function ver(Entrega $entrega)
    {
        if ($entrega->user_id !== Auth::id()) {
            abort(403);
        }

        $entrega->load('compras.cliente');
        return view('entregas.ver', compact('entrega'));
    }
    public function finalizar(Entrega $entrega)
    {
        // ✅ Verificar que sea el dueño
        if ($entrega->user_id !== Auth::id()) {
            abort(403);
        }

        // ✅ Condición: solo si venta > 0
        if ($entrega->venta <= 0) {
            return back()->with('mensaje', '⚠️ No se puede finalizar: la venta debe ser mayor a 0');
        }

        // ✅ Cambiar estado de la entrega
        $entrega->update(['estado' => 'finalizado']);

        // ✅ Cambiar estado de las compras relacionadas
        Compra::where('entrega_id', $entrega->id)
            ->update(['estado' => 'cerrado']);

        return back()->with('mensaje', '✅ Entrega finalizada correctamente');
    }
}

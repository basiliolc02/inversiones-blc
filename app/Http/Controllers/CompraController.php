<?php

namespace App\Http\Controllers;

use App\Models\Compra;
use App\Models\Entrega;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class CompraController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /*------------------------------------------------------------------*/
    // 💾 Guardar compra desde la calculadora
    /*------------------------------------------------------------------*/
    public function index(Request $request)
    {
        $buscar = $request->input('buscar');
        $estado = $request->input('estado', 'todos');

        // Filtrar compras ABIERTAS del usuario + búsqueda por cliente
        $comprasA = Compra::where('user_id', Auth::id())
            ->where('estado', 'vigente')
            ->when($buscar, function ($q) use ($buscar) {
                $q->whereHas('cliente', function ($sub) use ($buscar) {
                    $sub->where('nombres', 'like', "%{$buscar}%");
                });
            })
            ->with('cliente')
            ->orderBy('fecha_operacion', 'desc')
            ->paginate(10, ['*'], 'abiertas_page');

        $sumaPrecioGramoA = $comprasA->sum('precio_gramo');
        $sumaTotalA = $comprasA->sum('total_compra');
        $sumaPesoCA = $comprasA->sum('pesoC');
        $sumaPesoRA = $comprasA->sum('pesoR');

        // Filtrar compras ENTREGADAS
        $comprasE = Compra::where('user_id', Auth::id())
            ->where('estado', 'entregado')
            ->when($buscar, function ($q) use ($buscar) {
                $q->whereHas('cliente', function ($sub) use ($buscar) {
                    $sub->where('nombres', 'like', "%{$buscar}%");
                });
            })
            ->with('cliente')
            ->orderBy('fecha_operacion', 'desc')
            ->paginate(10, ['*'], 'entregadas_page');

        $sumaPrecioGramoE = $comprasE->sum('precio_gramo');
        $sumaTotalE = $comprasE->sum('total_compra');
        $sumaPesoCE = $comprasE->sum('pesoC');
        $sumaPesoRE = $comprasE->sum('pesoR');

        // Filtrar compras CERRADAS
        $comprasC = Compra::where('user_id', Auth::id())
            ->where('estado', 'cerrado')
            ->when($buscar, function ($q) use ($buscar) {
                $q->whereHas('cliente', function ($sub) use ($buscar) {
                    $sub->where('nombres', 'like', "%{$buscar}%");
                });
            })
            ->with('cliente')
            ->orderBy('fecha_operacion', 'desc')
            ->paginate(10, ['*'], 'cerradas_page');

        $sumaPrecioGramoC = $comprasC->sum('precio_gramo');
        $sumaTotalC = $comprasC->sum('total_compra');
        $sumaPesoCC = $comprasC->sum('pesoC');
        $sumaPesoRC = $comprasC->sum('pesoR');


        // ✅ Obtener cantidad de compras por cada entrega
        $cantidadPorEntrega = Compra::where('user_id', Auth::id())
            ->whereNotNull('entrega_id')
            ->selectRaw('entrega_id, COUNT(*) as total_compras, SUM(total_compra) as total_inversion, SUM(pesoR) as pesoReal')
            ->groupBy('entrega_id')
            ->get()
            ->keyBy('entrega_id');


        // Obtener IDs seleccionados de la sesión
        $seleccionadosA = session('compras_seleccionadasA', []);
        $seleccionadosE = session('compras_seleccionadasE', []);

        // Pasar a la vista
        return view('compras.index', compact(
            'comprasA',
            'sumaPrecioGramoA',
            'sumaTotalA',
            'sumaPesoCA',
            'sumaPesoRA',
            'comprasE',
            'sumaPrecioGramoE',
            'sumaTotalE',
            'sumaPesoCE',
            'sumaPesoRE',
            'comprasC',
            'sumaPrecioGramoC',
            'sumaTotalC',
            'sumaPesoCC',
            'sumaPesoRC',
            'buscar',
            'estado',
            'seleccionadosA',
            'seleccionadosE',
            'cantidadPorEntrega'
        ));
    }

    public function ver(Compra $compra)
    {
        if ($compra->user_id !== Auth::id()) abort(403);

        return view('compras.ver', compact('compra'));
    }

    public function store(Request $request)
    {
        //dd($request);
        $validated = $request->validate([
            'pesoC' => 'required|numeric|min:0.01',
            'pesoR' => 'required|numeric|min:0.01',
        ]);

        Compra::create($validated + ['user_id' => Auth::id()]);

        return back()->with('mensaje', '✅ Compra registrado correctamente');
    }

    public function update(Request $request, Compra $compra)
    {
        //$this->authorize('update', $compra);
        if ($compra->user_id !== Auth::id()) abort(403);

        $validated = $request->validate([
            'pesoC' => 'required|numeric|min:0.01',
            'pesoR' => 'required|numeric|min:0.01',
        ]);

        $compra->update($validated);

        return back()->with('mensajeEditar', '✅ Compra actualizado correctamente');
    }

    public function cambiarEstado(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:compras,id',
        ]);

        $compras = Compra::whereIn('id', $request->ids)->get();

        foreach ($compras as $compra) {
            // Aquí define tu lógica de cambio de estado
            // Ejemplo: de 'vigente' a 'entregado'
            if ($compra->estado === 'vigente') {
                $compra->estado = 'entregado';
            } elseif ($compra->estado === 'entregado') {
                $compra->estado = 'cerrado';
            }
            // o si quieres establecer un estado fijo:
            // $compra->estado = 'cerrado';
            $compra->save();
        }

        return response()->json([
            'success' => true,
            'mensaje' => 'Se actualizaron ' . count($compras) . ' compra(s)'
        ]);
    }


    public function cerrar(Request $request, Compra $compra)
    {
        if ($compra->user_id !== Auth::id()) abort(403);
        if ($compra->estado === 'cerrado') {
            return back()->with('error', 'La compra ya está cerrada');
        }

        $validated = $request->validate([
            'onza_cierre' => 'required|numeric|min:0',
            'dolar_cierre' => 'required|numeric|min:0',
        ]);

        // Recalcular con valores de cierre
        $gramosPorOnza = 31.1035;
        $precioGramoUSD = $validated['onza_cierre'] / $gramosPorOnza;
        $precioGramo = $precioGramoUSD * $validated['dolar_cierre'];
        $precioGramoLey = $precioGramo * $compra->ley;

        $compra->update([
            'onza_cierre' => $validated['onza_cierre'],
            'dolar_cierre' => $validated['dolar_cierre'],
            'precio_gramo' => round($precioGramoLey, 4),
            'total_compra' => round($precioGramoLey * $compra->pesoC, 2),
            'estado' => 'cerrado',
            'fecha_cierre' => now(),
        ]);

        return redirect()->route('compras.ver', $compra)
            ->with('mensaje', '✅ Compra cerrada correctamente');
    }

    public function guardar(Request $request)
    {
        //dd($request->all());
        // 🔐 Verificar sesión
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'mensaje' => 'No autenticado',
            ], 401);
        }

        // ✅ Validar
        $validated = $request->validate([
            'cliente_id' => 'required|exists:clientes,id',
            'onza' => 'required|numeric|min:0',
            'dolar' => 'required|numeric|min:0',
            'descuento' => 'required|numeric',
            'ley' => 'required|numeric|gt:0',
            'peso' => 'required|numeric|min:0.01',
            'precioGramo' => 'required',
            'valor_boton' => 'required|numeric',
        ]);

        // 📐 Normalizar ley
        $ley = $validated['ley'];
        if ($ley >= 1) $ley /= 100;

        $totalCompra = $validated['precioGramo'] * $validated['peso'];

        // 💾 Guardar
        try {
            $compra = Compra::create([
                'user_id' => Auth::id(),
                'cliente_id' => $validated['cliente_id'],
                'fecha_operacion' => now()->toDateTimeString(),
                'onza' => $validated['onza'],
                'ley' => $ley,
                'pesoC' => $validated['peso'],
                'pesoR' => null,
                'precio_gramo' => $validated['precioGramo'],
                'descuento' => $validated['descuento'],
                'residuos'  => null,
                'total_compra' => round($totalCompra, 0),
                'estado' => 'vigente',
                'entrega_id' => null,
            ]);

            return response()->json([
                'success' => true,
                'mensaje' => 'Compra registrada ✅',
                'compra_id' => $compra->id,
                'total' => round($totalCompra, 2),
            ]);
        } catch (\Exception $e) {
            // 🔴 Error detallado
            return response()->json([
                'success' => false,
                'mensaje' => 'Error al guardar',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function limpiarSeleccion(Request $request)
    {
        session()->forget('compras_seleccionadasA');
        return response()->json(['success' => true]);
    }

    public function seleccionar(Request $request)
    {
        $ids = session('compras_seleccionadasA', []);
        if (!in_array($request->id, $ids)) {
            $ids[] = $request->id;
        }
        session(['compras_seleccionadasA' => $ids]);
        return response()->json(['success' => true, 'total' => count($ids)]);
    }

    public function deseleccionar(Request $request)
    {
        $ids = session('compras_seleccionadasA', []);
        $ids = array_filter($ids, fn($i) => $i != $request->id);
        session(['compras_seleccionadasA' => $ids]);
        return response()->json(['success' => true, 'total' => count($ids)]);
    }
    //ENTREGADOS
    public function limpiarSeleccionE(Request $request)
    {
        session()->forget('compras_seleccionadasE');
        return response()->json(['success' => true]);
    }

    public function seleccionarE(Request $request)
    {
        $ids = session('compras_seleccionadasE', []);
        if (!in_array($request->id, $ids)) {
            $ids[] = $request->id;
        }
        session(['compras_seleccionadasE' => $ids]);
        return response()->json(['success' => true, 'total' => count($ids)]);
    }

    public function deseleccionarE(Request $request)
    {
        $ids = session('compras_seleccionadasE', []);
        $ids = array_filter($ids, fn($i) => $i != $request->id);
        session(['compras_seleccionadasE' => $ids]);
        return response()->json(['success' => true, 'total' => count($ids)]);
    }

    // ✅ Este es el método que crea UNA SOLA entrega
    public function entregarMasivo(Request $request)
    {
        $ids = session('compras_seleccionadasA', []);

        if (empty($ids)) {
            return response()->json(['success' => false, 'mensaje' => 'No hay compras seleccionadas']);
        }

        // Obtener todas las compras seleccionadas
        $compras = Compra::whereIn('id', $ids)
            ->where('user_id', Auth::id())
            ->whereNull('entrega_id')
            ->get();

        if ($compras->isEmpty()) {
            session()->forget('compras_seleccionadasA');
            return response()->json(['success' => false, 'mensaje' => 'Las compras ya fueron procesadas']);
        }

        // Calcular totales
        $sumaTotal = $compras->sum('total_compra');
        $sumaPesoR = $compras->sum('pesoR');
        $promedioLey = $compras->avg('ley');

        // ✅ CREAR UNA SOLA ENTREGA
        $entrega = Entrega::create([
            'fecha_abierta' => now()->toDateString(),
            'inversion' => $sumaTotal,
            'pesoE' => $sumaPesoR,
            'ley' => $promedioLey,
            'estado' => 'entregado',
            'user_id' => Auth::id(),
        ]);

        // Asignar entrega a todas las compras
        Compra::whereIn('id', $compras->pluck('id'))
            ->update([
                'entrega_id' => $entrega->id,
                'estado' => 'entregado',
            ]);

        // Limpiar selección
        session()->forget('compras_seleccionadasA');

        return response()->json([
            'success' => true,
            'mensaje' => 'Entrega #' . $entrega->id . ' creada con ' . $compras->count() . ' compra(s)',
            'entrega_id' => $entrega->id,
            'inversion' => $sumaTotal,
            'pesoE' => $sumaPesoR,
        ]);
    }

    /*------------------------------------------------------------------*/
    // 📦 Crear Entrega con compras seleccionadas
    /*------------------------------------------------------------------*/
    public function crearEntrega(Request $request)
    {
        $validated = $request->validate([
            'compra_ids' => 'required|array|min:1',
            'compra_ids.*' => 'exists:compras,id',
            'obs' => 'nullable|string',
        ]);

        $compras = Compra::where('user_id', Auth::id())
            ->whereIn('id', $validated['compra_ids'])
            ->where('estado', 'vigente')
            ->get();

        if ($compras->isEmpty()) {
            return response()->json(['error' => 'No hay compras seleccionadas válidas'], 422);
        }

        // Calcular totales
        $inversion = $compras->sum('total_compra');
        $pesoE = $compras->sum('pesoC');

        // Crear entrega
        $entrega = Entrega::create([
            'user_id' => Auth::id(),
            'fecha_abierta' => now()->toDateString(),
            'inversion' => $inversion,
            'pesoE' => $pesoE,
            'estado' => 'entregada',
            'obs' => $validated['obs'] ?? null,
        ]);

        // Asignar entrega a cada compra
        Compra::whereIn('id', $compras->pluck('id'))
            ->update([
                'entrega_id' => $entrega->id,
                'estado' => 'entregado',
            ]);

        return response()->json([
            'success' => true,
            'mensaje' => 'Entrega creada correctamente',
            'entrega_id' => $entrega->id,
            'inversion' => $inversion,
            'pesoE' => $pesoE,
        ]);
    }

    /*------------------------------------------------------------------*/
    // 🔒 Cerrar Entrega
    /*------------------------------------------------------------------*/
    public function cerrarEntrega(Request $request, Entrega $entrega)
    {
        if ($entrega->user_id !== Auth::id()) {
            abort(403, 'No autorizado');
        }

        $validated = $request->validate([
            'pesoF' => 'required|numeric|min:0',
            'ley' => 'required|numeric',
            'venta' => 'required|numeric|min:0',
            'obs' => 'nullable|string',
        ]);

        $ganancia = $validated['venta'] - $entrega->inversion;

        $entrega->update([
            'pesoF' => $validated['pesoF'],
            'ley' => $validated['ley'],
            'venta' => $validated['venta'],
            'ganancia' => $ganancia,
            'fecha_cierre' => now()->toDateString(),
            'estado' => 'cerrada',
            'obs' => $validated['obs'] ?? $entrega->obs,
        ]);

        // Marcar compras como finalizadas
        $entrega->compras()->update(['estado' => 'finalizado']);

        return response()->json([
            'success' => true,
            'mensaje' => 'Entrega cerrada',
            'ganancia' => $ganancia,
        ]);
    }
    public function generarPDF(Request $request)
    {
        // Validar datos
        $datos = $request->validate([
            'cliente'      => 'required|string',
            'fecha'        => 'required|string',
            'peso'         => 'required|string',
            'precio_gramo' => 'required|string',
            'total'        => 'required|string',
        ]);

        // 📄 Tamaño personalizado ticket: 8cm × 15cm (en puntos: 1cm ≈ 28.35pt)
        $customPaper = [0, 0, 226.77, 425.19]; // [izq, arriba, ancho, alto] en puntos

        // Cargar la vista con los datos
        $pdf = Pdf::loadView('compras.comprobante-ticket', $datos)
            ->setPaper($customPaper, 'portrait');

        // Descargar el PDF con nombre personalizado
        $nombreArchivo = 'comprobante_' . preg_replace('/[^A-Za-z0-9_-]/', '_', $datos['cliente']) . '_' . date('YmdHis') . '.pdf';

        //return $pdf->download($nombreArchivo);
        return $pdf->stream($nombreArchivo);
        
    }
}

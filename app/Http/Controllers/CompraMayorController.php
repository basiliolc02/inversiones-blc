<?php

namespace App\Http\Controllers;

use App\Models\Onza;
use App\Models\Cliente;
use App\Models\CompraMayor;
use App\Models\DetalleCompra;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CompraMayorController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    public function index()
    {
        $buscar = request()->input('buscar', ''); // Término de búsqueda

        // Filtrar compras ABIERTAS del usuario + búsqueda por cliente
        $comprasAbiertas = CompraMayor::where('user_id', Auth::id())
            ->where('estado', 'aperturado')
            ->when($buscar, function ($q) use ($buscar) {
                $q->whereHas('cliente', function ($sub) use ($buscar) {
                    $sub->where('nombres', 'like', "%{$buscar}%");
                });
            })
            ->with('cliente') // Cargar datos del cliente
            ->orderBy('fecha_operacion', 'desc')
            ->paginate(10, ['*'], 'abiertas_page'); // 👈 10 por página
            //->get();

        // Filtrar compras CERRADAS
        $comprasCerradas = CompraMayor::where('user_id', Auth::id())
            ->where('estado', 'cerrado')
            ->when($buscar, function ($q) use ($buscar) {
                $q->whereHas('cliente', function ($sub) use ($buscar) {
                    $sub->where('nombres', 'like', "%{$buscar}%");
                });
            })
            ->with('cliente')
            ->orderBy('fecha_operacion', 'desc')
            ->paginate(10, ['*'], 'cerradas_page'); // 👈 10 por página
            //->limit(20)
            //->get();

        return view('compra_mayors.index', compact('comprasAbiertas', 'comprasCerradas', 'buscar'));
    }

    public function buscar()
    {
        $buscar = request()->input('q', '');

        $comprasAbiertas = CompraMayor::where('user_id', Auth::id())
            ->where('estado', 'aperturado')
            ->when($buscar, function ($q) use ($buscar) {
                $q->whereHas('cliente', function ($sub) use ($buscar) {
                    $sub->where('nombres', 'like', "%{$buscar}%");
                });
            })
            ->with('cliente')
            ->orderBy('fecha_operacion', 'desc')
            ->get();

        $comprasCerradas = CompraMayor::where('user_id', Auth::id())
            ->where('estado', 'cerrado')
            ->when($buscar, function ($q) use ($buscar) {
                $q->whereHas('cliente', function ($sub) use ($buscar) {
                    $sub->where('nombres', 'like', "%{$buscar}%");
                });
            })
            ->with('cliente')
            ->orderBy('fecha_operacion', 'desc')
            ->limit(20)
            ->get();

        return response()->json([
            'buscar' => $buscar,
            'abiertas' => $comprasAbiertas,
            'cerradas' => $comprasCerradas,
        ]);
    }

    public function crear()
    {
        $clientes = Cliente::where('user_id', Auth::id())
            ->orderBy('nombres')
            ->get();

        $ultimo = Onza::where('user_id', Auth::id())
            ->latest()
            ->first();

        if ($ultimo) {
            $onza = $ultimo->onza;
            $descuento = $ultimo->descuento ?? 0;
            $proconza = ($onza / 31.1035) * (1 - ($descuento / 100));
            $proconza = floor($proconza * 100) / 100;
        } else {
            $proconza = null;
        }

        return view('calcular.compraMayor', compact('clientes', 'ultimo', 'proconza'));
    }

    public function guardarValores(Request $request)
    {
        $datos = $request->validate([
            'onza'      => 'required|numeric',
            'dolar'     => 'required|numeric',
            'descuento' => 'nullable|numeric',
        ]);

        Onza::updateOrCreate(
            ['user_id' => Auth::id()],
            [
                'onza'      => $datos['onza'],
                'dolar'     => $datos['dolar'],
                'descuento' => $datos['descuento'] ?? 0,
            ]
        );

        return response()->json(['guardado' => true]);
    }

    // 🔓 APERTURA — Guardar compra abierta
    public function guardar(Request $request)
    {
        // dd($request->input());
        $datos = $request->validate([
            'cliente_id'       => 'required|exists:clientes,id',
            'onza'             => 'required|numeric',
            'dolar'            => 'required|numeric',
            'descuento'        => 'nullable|numeric',
            'proconzaC'        => 'required|numeric',
            'obs'              => 'nullable|string',
            'detalles'         => 'required|array|min:1',
            'detalles.*.peso'  => 'required|numeric|min:0',
            'detalles.*.ley'   => 'required|numeric',
            'detalles.*.fino'  => 'required|numeric',
            'detalles.*.sub_total'   => 'required|numeric',
        ]);

        $detallesLimpios = [];
        foreach ($datos['detalles'] as $fila) {
            $detallesLimpios[] = [
                'peso' => (float)($fila['peso'] ?? 0),
                'ley'  => (float)($fila['ley'] ?? 0),
                'fino' => (float)($fila['fino'] ?? 0),
                'sub_total'  => (float)($fila['sub_total'] ?? 0),
            ];
        }

        $descuento = $datos['descuento'] ?? 0;
        $precioBaseGramo = ($datos['onza'] / 31.1035) * $datos['dolar'];
        $precioFinalGramo = $precioBaseGramo * (1 - $descuento / 100);

        // ✅ GUARDAR COMO onza_inicio
        $compra = CompraMayor::create([
            'cliente_id'      => $datos['cliente_id'],
            'user_id'         => Auth::id(),
            'fecha_operacion' => now()->format('Y-m-d'),
            'onza_inicio'     => $datos['onza'], // ← APERTURA
            'dolar'           => $datos['dolar'],
            'descuento'       => $descuento,
            'proconzaC'       => $datos['proconzaC'],
            'monto_adelanto'  => 0,
            'monto_saldo'     => 0,
            'monto_final'     => 0,
            'obs'             => $datos['obs'] ?? '',
            'estado'          => 'aperturado',
        ]);

        $montoTotal = 0;
        foreach ($detallesLimpios as $det) {
            $peso = $det['peso'];
            $ley = $det['ley'] >= 1 ? $det['ley'] / 100 : $det['ley'];
            $fino = $det['fino'];
            $subTotal = $det['sub_total'];

            DetalleCompra::create([
                'compra_mayor_id' => $compra->id,
                'peso'            => $peso,
                'ley'             => $ley,
                'fino'            => $fino,
                'sub_total'       => $subTotal,
                'user_id'         => Auth::id(),
            ]);

            $montoTotal += $subTotal;
        }

        $compra->actualizarTotales();
        $compra->monto_final = $montoTotal;
        $compra->save();

        return redirect()->route('compra_mayors.ver', $compra)
            ->with('mensaje', "✅ Compra ABIERTA — ID: {$compra->id} — " . count($detallesLimpios) . " filas")
            ->with('compra_actual_id', $compra->id)
            ->with('monto_adelanto', $compra->monto_adelanto);
    }



    // 💰 Registrar ADELANTO
    public function registrarAdelanto(Request $request, CompraMayor $compraMayor)
    {
        if ($compraMayor->user_id !== Auth::id()) abort(403);
        if ($compraMayor->estado === 'cerrado') {
            return response()->json(['error' => 'Compra ya cerrada'], 400);
        }

        $validado = $request->validate([
            'monto_adelanto' => 'required|numeric|min:0',
        ]);

        $compraMayor->monto_adelanto += $validado['monto_adelanto'];
        $compraMayor->monto_saldo = $compraMayor->monto_final - ($compraMayor->monto_adelanto / $compraMayor->dolar);
        $compraMayor->save();
        $adelantoUSD = $compraMayor->monto_adelanto;
        $adelantoPEN = $compraMayor->monto_adelanto * $compraMayor->dolar;

        return response()->json([
            'mensaje' => '✅ Adelanto registrado',
            'monto_adelanto' => $compraMayor->monto_adelanto,
            'monto_saldo' => $compraMayor->monto_saldo,
            'dolar' => $compraMayor->dolar,
            'convertido_de' => 'S/ ' . number_format($adelantoPEN, 2) . ' → $ ' . number_format($adelantoUSD, 4)
        ]);
    }

    // 🔒 CERRAR — Recalcular con valor ACTUAL de onza
    public function cerrarCompra(Request $request, CompraMayor $compraMayor)
    {

        if ($compraMayor->user_id !== Auth::id()) abort(403);
        if ($compraMayor->estado === 'cerrado') {
            return back()->with('error', 'La compra ya está cerrada');
        }

        // Valores de CIERRE
        $onzaCierre = $request->input('onza_cierre', $compraMayor->onza_inicio);
        $dolarCierre = $request->input('dolar_cierre', $compraMayor->dolar);
        $descuento = $compraMayor->descuento;

        // Recalcular TODO con precio de CIERRE
        $proconzaCierre = ($onzaCierre / 31.1035) * (1 - $descuento / 100);
        $proconzaCierre = floor($proconzaCierre * 100) / 100;

        $montoRecalculado = 0;
  
        // ✅ ACTUALIZAR CADA DETALLE: sub_total = fino × proconzaCierre
        foreach ($compraMayor->detalles as $det) {
            // Recalcular sub_total para cada fila
            $nuevoSubTotal = $det->fino * $proconzaCierre;

            // Actualizar en la tabla detalle_compras
            $det->sub_total = $nuevoSubTotal;
            $det->save();

            // Acumular para el monto total
            $montoRecalculado += $nuevoSubTotal;
        }
        //truca decimales sin redondear 100 es con 2 digitos, 1000 es con 3 digitos ...
        $montoRecalculado = floor($montoRecalculado * 100) / 100;

        $saldoFinal = $montoRecalculado - ($compraMayor->monto_adelanto / $dolarCierre);

        // redondea decimales
        $saldoFinal = round($saldoFinal, 2);

        $compraMayor->update([
            'onza_cierre' => $onzaCierre,
            'proconzaC'   => $proconzaCierre,
            'dolar'       => $dolarCierre,
            'monto_final' => $montoRecalculado,
            'monto_saldo' => $saldoFinal,
            'estado'      => 'cerrado',
        ]);

        return redirect()->route('compra_mayors.comprobante', $compraMayor)
            ->with('mensaje', "✅ Compra CERRADA — Saldo: S/. " . number_format($saldoFinal, 2));
    }

    // 🧾 Comprobante
    public function comprobante(CompraMayor $compraMayor)
    {
        if ($compraMayor->user_id !== Auth::id()) abort(403);
        $compraMayor->load(['cliente', 'detalles']);
        return view('compras.comprobante', compact('compraMayor'));
    }

    public function ver(CompraMayor $compraMayor)
    {
        if ($compraMayor->user_id !== Auth::id()) abort(403);
        $compraMayor->load(['cliente', 'detalles']);
        return view('compra_mayors.ver', compact('compraMayor'));
    }

    public function listar()
    {
        $compras = CompraMayor::with('cliente')
            ->where('user_id', Auth::id())
            ->latest('fecha_operacion')
            ->paginate(10);
        return view('compra_mayors.listar', compact('compras'));
    }

    public function guardarCliente(Request $request)
    {
        $validado = $request->validate([
            'nombres' => 'required|string',
            'dni'     => 'required|string|max:12|unique:clientes',
            'telefono' => 'nullable|string',
        ]);
        $validado['user_id'] = Auth::id();
        return response()->json(Cliente::create($validado));
    }
}

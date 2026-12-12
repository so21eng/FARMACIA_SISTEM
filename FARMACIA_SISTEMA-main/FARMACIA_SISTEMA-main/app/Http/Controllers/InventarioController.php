<?php

namespace App\Http\Controllers;

use App\Models\Lote;
use App\Models\Producto;
use App\Models\InventarioMovimiento;
use App\Models\InventarioTraslado;
use App\Models\UbicacionFisica;
use App\Services\InventoryStock;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InventarioController extends Controller
{
    public function index()
    {
        $hoy = now()->toDateString();
        $limiteVencimiento = now()->addDays(30)->toDateString();

        $resumen = [
            'productos' => Producto::query()->count(),
            'unidadesRegistradas' => DB::query()
                ->fromSub($this->stockQuery(), 'stock_totales')
                ->sum('existencias'),
            'lotes' => Lote::query()->count(),
            'vencidos' => Lote::query()->whereDate('fecha_vencimiento', '<', $hoy)->count(),
            'porVencer' => Lote::query()
                ->whereDate('fecha_vencimiento', '>=', $hoy)
                ->whereDate('fecha_vencimiento', '<=', $limiteVencimiento)
                ->count(),
        ];

        $ultimasEntradas = $this->movimientosQuery()
            ->orderByDesc('fecha')
            ->limit(8)
            ->get();

        $activity = $this->movimientosQuery()
            ->where('fecha', '>=', now()->subDays(6)->startOfDay())
            ->select([])
            ->selectRaw('DATE(fecha) as dia, SUM(CASE WHEN signo = 1 THEN cantidad ELSE 0 END) as entradas, SUM(CASE WHEN signo = -1 THEN cantidad ELSE 0 END) as salidas')
            ->groupByRaw('DATE(fecha)')
            ->get()
            ->keyBy('dia');

        $chartLabels = [];
        $chartEntries = [];
        $chartExits = [];
        for ($offset = 6; $offset >= 0; $offset--) {
            $day = now()->subDays($offset);
            $chartLabels[] = $day->format('d/m');
            $chartEntries[] = (float) ($activity->get($day->toDateString())->entradas ?? 0);
            $chartExits[] = (float) ($activity->get($day->toDateString())->salidas ?? 0);
        }
        $categoryTotals = $this->totalesPorCategoria();

        return view('admin.inventario.index', [
            'section' => 'panel',
            'title' => 'Panel de inventario',
            'resumen' => $resumen,
            'ultimasEntradas' => $ultimasEntradas,
            'chartLabels' => $chartLabels,
            'chartEntries' => $chartEntries,
            'chartExits' => $chartExits,
            'categoryLabels' => $categoryTotals->pluck('categoria'),
            'categoryStocks' => $categoryTotals->pluck('unidades')->map(fn ($value) => (float) $value),
        ]);
    }

    public function resumen()
    {
        return view('admin.inventario.index', [
            'section' => 'resumen',
            'title' => 'Resumen de inventario',
            'totalesPorCategoria' => $this->totalesPorCategoria(),
        ]);
    }

    public function existencias(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $ubicacionId = $request->integer('ubicacion_id');
        $productos = Producto::query()
            ->with(['categoria:id,nombre'])
            ->leftJoinSub($this->stockQuery($ubicacionId > 0 ? $ubicacionId : null), 'stock', 'stock.producto_id', '=', 'productos.id')
            ->select('productos.*')
            ->addSelect(DB::raw('COALESCE(stock.existencias, 0) as existencias'))
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('codigo_producto', 'like', '%' . $search . '%')
                        ->orWhere('nombre_comercial', 'like', '%' . $search . '%')
                        ->orWhere('nombre_generico', 'like', '%' . $search . '%');
                });
            })
            ->orderBy('nombre_comercial')
            ->paginate(15)
            ->withQueryString();

        return view('admin.inventario.index', [
            'section' => 'existencias',
            'title' => 'Existencias',
            'productos' => $productos,
            'search' => $search,
            'ubicaciones' => $this->ubicaciones(),
            'ubicacionId' => $ubicacionId,
        ]);
    }

    public function movimientos(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $movimientos = $this->movimientosQuery()
            ->when($search !== '', function (Builder $query) use ($search) {
                $query->where(function (Builder $query) use ($search) {
                    $query->where('codigo_producto', 'like', '%' . $search . '%')
                        ->orWhere('producto', 'like', '%' . $search . '%')
                        ->orWhere('lote', 'like', '%' . $search . '%');
                });
            })
            ->orderByDesc('fecha')
            ->paginate(15)
            ->withQueryString();

        return view('admin.inventario.index', [
            'section' => 'movimientos',
            'title' => 'Movimientos de inventario',
            'movimientos' => $movimientos,
            'search' => $search,
        ]);
    }

    public function kardex(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $productos = Producto::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where('codigo_producto', 'like', '%' . $search . '%')
                    ->orWhere('nombre_comercial', 'like', '%' . $search . '%');
            })
            ->orderBy('nombre_comercial')
            ->get(['id', 'codigo_producto', 'nombre_comercial']);

        $producto = null;
        $movimientos = null;
        $productoId = $request->integer('producto_id');

        if ($productoId > 0) {
            $producto = Producto::query()->findOrFail($productoId);
            $movimientos = $this->movimientosQuery()
                ->where('producto_id', $producto->id)
                ->orderBy('fecha')
                ->orderBy('origen_orden')
                ->orderBy('id')
                ->paginate(20)
                ->withQueryString();

            $primerMovimiento = $movimientos->first();
            if ($primerMovimiento) {
                $saldoInicial = $this->movimientosQuery()
                    ->where('producto_id', $producto->id)
                    ->where(function (Builder $query) use ($primerMovimiento) {
                        $query->where('fecha', '<', $primerMovimiento->fecha)
                            ->orWhere(function (Builder $query) use ($primerMovimiento) {
                                $query->where('fecha', '=', $primerMovimiento->fecha)
                                    ->where(function (Builder $query) use ($primerMovimiento) {
                                        $query->where('origen_orden', '<', $primerMovimiento->origen_orden)
                                            ->orWhere(function (Builder $query) use ($primerMovimiento) {
                                                $query->where('origen_orden', '=', $primerMovimiento->origen_orden)
                                                    ->where('id', '<', $primerMovimiento->id);
                                            });
                                    });
                            });
                    })
                    ->sum(DB::raw('cantidad * signo'));
            } else {
                $saldoInicial = 0;
            }
        } else {
            $saldoInicial = 0;
        }

        return view('admin.inventario.index', [
            'section' => 'kardex',
            'title' => 'Kardex de productos',
            'productos' => $productos,
            'producto' => $producto,
            'movimientos' => $movimientos,
            'search' => $search,
            'saldoInicial' => $saldoInicial,
        ]);
    }

    public function vencimientos()
    {
        $lotes = Lote::query()
            ->with(['proveedor:id,nombre', 'productos:id,nombre_comercial'])
            ->whereDate('fecha_vencimiento', '<=', now()->addDays(60)->toDateString())
            ->orderBy('fecha_vencimiento')
            ->paginate(15);

        return view('admin.inventario.index', [
            'section' => 'vencimientos',
            'title' => 'Lotes vencidos y por vencer',
            'lotes' => $lotes,
        ]);
    }

    public function reportes()
    {
        $productos = Producto::query()
            ->with(['categoria:id,nombre'])
            ->leftJoinSub($this->stockQuery(), 'stock', 'stock.producto_id', '=', 'productos.id')
            ->select('productos.*')
            ->addSelect(DB::raw('COALESCE(stock.existencias, 0) as existencias'))
            ->orderBy('nombre_comercial')
            ->paginate(20);

        return view('admin.inventario.index', [
            'section' => 'reportes',
            'title' => 'Reportes de inventario',
            'productos' => $productos,
            'totalesPorCategoria' => $this->totalesPorCategoria(),
        ]);
    }

    public function ajustes(InventoryStock $stock)
    {
        $ajustes = $this->movimientosQuery()
            ->whereIn('movimiento', ['ajuste_entrada', 'ajuste_salida'])
            ->orderByDesc('fecha')
            ->paginate(15);

        return view('admin.inventario.index', [
            'section' => 'ajustes',
            'title' => 'Ajustes de inventario',
            'ajustes' => $ajustes,
            'productos' => Producto::query()->orderBy('nombre_comercial')->get(['id', 'codigo_producto', 'nombre_comercial']),
            'ubicaciones' => $this->ubicaciones(),
            'lotes' => DB::table('lote_producto')
                ->join('productos', 'productos.id', '=', 'lote_producto.producto_id')
                ->join('lotes', 'lotes.id', '=', 'lote_producto.lote_id')
                ->select('lote_producto.id', 'lote_producto.producto_id', 'lotes.codigo', 'lotes.fecha_vencimiento', 'productos.nombre_comercial', 'productos.codigo_producto')
                ->orderBy('productos.nombre_comercial')
                ->orderBy('lotes.fecha_vencimiento')
                ->get()
                ->map(function ($lote) use ($stock) {
                    $lote->existencias = $stock->availableAtLot((int) $lote->id, null);
                    return $lote;
                }),
        ]);
    }

    public function storeAjuste(Request $request, InventoryStock $stock)
    {
        $data = $this->validateWithBag('adjustment', $request, [
            'producto_id' => ['required', 'integer', 'exists:productos,id'],
            'lote_producto_id' => ['required', 'integer', 'exists:lote_producto,id'],
            'ubicacion_fisica_id' => ['nullable', 'integer', 'exists:ubicaciones_fisicas,id'],
            'tipo' => ['required', 'in:entrada,salida'],
            'cantidad' => ['required', 'numeric', 'gt:0', 'max:999999999'],
            'observacion' => ['required', 'string', 'max:1000'],
        ], [
            'producto_id.required' => 'Selecciona un producto.',
            'ubicacion_fisica_id.exists' => 'La ubicación seleccionada no existe.',
            'tipo.required' => 'Selecciona el tipo de ajuste.',
            'cantidad.required' => 'Indica la cantidad del ajuste.',
            'cantidad.gt' => 'La cantidad debe ser mayor que cero.',
            'observacion.required' => 'Describe el motivo del ajuste.',
        ]);

        $ubicacionId = isset($data['ubicacion_fisica_id']) ? (int) $data['ubicacion_fisica_id'] : null;
        $productoId = (int) $data['producto_id'];

        $error = DB::transaction(function () use ($data, $ubicacionId, $productoId, $stock) {
            Producto::query()->lockForUpdate()->findOrFail($productoId);
            $lot = DB::table('lote_producto')
                ->where('id', $data['lote_producto_id'])
                ->where('producto_id', $productoId)
                ->lockForUpdate()
                ->first();
            if (!$lot) {
                return 'El lote seleccionado no corresponde al producto.';
            }
            $cantidad = (float) $data['cantidad'];

            if ($data['tipo'] === 'salida' && $cantidad > $stock->availableAtLot((int) $lot->id, $ubicacionId)) {
                return 'La cantidad del ajuste supera las existencias de ese lote en la ubicación.';
            }

            InventarioMovimiento::create([
                'producto_id' => $productoId,
                'lote_producto_id' => $lot->id,
                'ubicacion_fisica_id' => $ubicacionId,
                'user_id' => auth()->id(),
                'tipo' => $data['tipo'] === 'entrada' ? 'ajuste_entrada' : 'ajuste_salida',
                'cantidad' => $cantidad,
                'observacion' => trim($data['observacion']),
            ]);

            return null;
        });

        if ($error !== null) {
            return back()->withErrors(['cantidad' => $error], 'adjustment')->withInput();
        }

        return redirect()->route('admin.inventario.ajustes')->with('success', 'Ajuste de inventario registrado.');
    }

    public function traslados()
    {
        $traslados = InventarioTraslado::query()
            ->with([
                'producto:id,codigo_producto,nombre_comercial',
                'origen.sucursal:id,nombre',
                'destino.sucursal:id,nombre',
                'usuario:id,name',
            ])
            ->orderByDesc('created_at')
            ->paginate(15);

        return view('admin.inventario.index', [
            'section' => 'traslados',
            'title' => 'Traslados entre ubicaciones',
            'traslados' => $traslados,
            'productos' => Producto::query()->orderBy('nombre_comercial')->get(['id', 'codigo_producto', 'nombre_comercial']),
            'ubicaciones' => $this->ubicaciones(),
        ]);
    }

    public function storeTraslado(Request $request, InventoryStock $stock)
    {
        $data = $this->validateWithBag('transfer', $request, [
            'producto_id' => ['required', 'integer', 'exists:productos,id'],
            'ubicacion_origen_id' => ['nullable', 'integer', 'exists:ubicaciones_fisicas,id'],
            'ubicacion_destino_id' => ['nullable', 'integer', 'exists:ubicaciones_fisicas,id'],
            'cantidad' => ['required', 'numeric', 'gt:0', 'max:999999999'],
            'observacion' => ['nullable', 'string', 'max:1000'],
        ], [
            'producto_id.required' => 'Selecciona un producto.',
            'ubicacion_origen_id.exists' => 'La ubicación de origen no existe.',
            'ubicacion_destino_id.exists' => 'La ubicación de destino no existe.',
            'cantidad.required' => 'Indica la cantidad que se trasladará.',
            'cantidad.gt' => 'La cantidad debe ser mayor que cero.',
        ]);

        $origenId = isset($data['ubicacion_origen_id']) ? (int) $data['ubicacion_origen_id'] : null;
        $destinoId = isset($data['ubicacion_destino_id']) ? (int) $data['ubicacion_destino_id'] : null;

        if ($origenId === $destinoId) {
            return back()->withErrors([
                'ubicacion_destino_id' => 'El origen y el destino deben ser distintos.',
            ], 'transfer')->withInput();
        }

        $productoId = (int) $data['producto_id'];
        $error = DB::transaction(function () use ($data, $origenId, $destinoId, $productoId, $stock) {
            Producto::query()->lockForUpdate()->findOrFail($productoId);
            $cantidad = (float) $data['cantidad'];
            $allocations = $stock->allocate($productoId, $origenId, $cantidad);
            if ($allocations === null) {
                return 'La cantidad solicitada supera las existencias disponibles en el origen.';
            }

            $traslado = InventarioTraslado::create([
                'producto_id' => $productoId,
                'ubicacion_origen_id' => $origenId,
                'ubicacion_destino_id' => $destinoId,
                'cantidad' => $cantidad,
                'observacion' => $data['observacion'] ?? null,
                'user_id' => auth()->id(),
            ]);

            foreach ($allocations as $allocation) {
                InventarioMovimiento::create([
                    'producto_id' => $productoId,
                    'lote_producto_id' => $allocation['lote_producto_id'],
                    'ubicacion_fisica_id' => $origenId,
                    'traslado_id' => $traslado->id,
                    'user_id' => auth()->id(),
                    'tipo' => 'traslado_salida',
                    'cantidad' => $allocation['cantidad'],
                    'observacion' => $data['observacion'] ?? null,
                ]);

                InventarioMovimiento::create([
                    'producto_id' => $productoId,
                    'lote_producto_id' => $allocation['lote_producto_id'],
                    'ubicacion_fisica_id' => $destinoId,
                    'traslado_id' => $traslado->id,
                    'user_id' => auth()->id(),
                    'tipo' => 'traslado_entrada',
                    'cantidad' => $allocation['cantidad'],
                    'observacion' => $data['observacion'] ?? null,
                ]);
            }

            return null;
        });

        if ($error !== null) {
            return back()->withErrors(['cantidad' => $error], 'transfer')->withInput();
        }

        return redirect()->route('admin.inventario.traslados')->with('success', 'Traslado registrado correctamente.');
    }

    private function ubicaciones()
    {
        return UbicacionFisica::query()
            ->with('sucursal:id,nombre')
            ->orderBy('sucursal_id')
            ->orderBy('nombre')
            ->get();
    }

    private function stockQuery(?int $ubicacionId = null): Builder
    {
        $lotes = DB::table('lote_producto')
            ->select('producto_id')
            ->selectRaw('SUM(cantidad) as saldo')
            ->when($ubicacionId !== null, fn (Builder $query) => $query->where('ubicacion_fisica_id', $ubicacionId))
            ->groupBy('producto_id');

        $movimientos = DB::table('inventario_movimientos')
            ->select('producto_id')
            ->selectRaw("SUM(CASE WHEN tipo IN ('ajuste_salida', 'traslado_salida', 'venta_salida') THEN -cantidad ELSE cantidad END) as saldo")
            ->when($ubicacionId !== null, fn (Builder $query) => $query->where('ubicacion_fisica_id', $ubicacionId))
            ->groupBy('producto_id');

        return DB::query()
            ->fromSub($lotes->unionAll($movimientos), 'stock_filas')
            ->select('producto_id')
            ->selectRaw('SUM(saldo) as existencias')
            ->groupBy('producto_id');
    }

    private function totalesPorCategoria()
    {
        return DB::table('productos')
            ->leftJoin('categorias', 'categorias.id', '=', 'productos.categoria_id')
            ->leftJoinSub($this->stockQuery(), 'stock', 'stock.producto_id', '=', 'productos.id')
            ->select('categorias.nombre as categoria')
            ->selectRaw('COUNT(DISTINCT productos.id) as productos')
            ->selectRaw('COALESCE(SUM(stock.existencias), 0) as unidades')
            ->groupBy('categorias.id', 'categorias.nombre')
            ->orderBy('categorias.nombre')
            ->get();
    }

    private function movimientosQuery(): Builder
    {
        $entradasLote = DB::table('lote_producto')
            ->join('productos', 'productos.id', '=', 'lote_producto.producto_id')
            ->join('lotes', 'lotes.id', '=', 'lote_producto.lote_id')
            ->leftJoin('proveedores', 'proveedores.id', '=', 'lotes.proveedor_id')
            ->leftJoin('ubicaciones_fisicas', 'ubicaciones_fisicas.id', '=', 'lote_producto.ubicacion_fisica_id')
            ->leftJoin('sucursales', 'sucursales.id', '=', 'ubicaciones_fisicas.sucursal_id')
            ->selectRaw("lote_producto.id, lote_producto.created_at as fecha, lote_producto.cantidad, lote_producto.costo_unitario, productos.id as producto_id, productos.codigo_producto, productos.nombre_comercial as producto, lotes.codigo as lote, proveedores.nombre as proveedor, ubicaciones_fisicas.nombre as ubicacion, sucursales.nombre as sucursal, 'Entrada por lote' as movimiento, 1 as signo, 0 as origen_orden, NULL as observacion");

        $ajustesTraslados = DB::table('inventario_movimientos')
            ->join('productos', 'productos.id', '=', 'inventario_movimientos.producto_id')
            ->leftJoin('ubicaciones_fisicas', 'ubicaciones_fisicas.id', '=', 'inventario_movimientos.ubicacion_fisica_id')
            ->leftJoin('sucursales', 'sucursales.id', '=', 'ubicaciones_fisicas.sucursal_id')
            ->leftJoin('ventas', 'ventas.id', '=', 'inventario_movimientos.venta_id')
            ->selectRaw("inventario_movimientos.id, inventario_movimientos.created_at as fecha, inventario_movimientos.cantidad, NULL as costo_unitario, productos.id as producto_id, productos.codigo_producto, productos.nombre_comercial as producto, COALESCE(ventas.codigo, CAST(inventario_movimientos.traslado_id AS CHAR)) as lote, NULL as proveedor, ubicaciones_fisicas.nombre as ubicacion, sucursales.nombre as sucursal, inventario_movimientos.tipo as movimiento, CASE WHEN inventario_movimientos.tipo IN ('ajuste_salida', 'traslado_salida', 'venta_salida') THEN -1 ELSE 1 END as signo, 1 as origen_orden, inventario_movimientos.observacion");

        return DB::query()
            ->fromSub($entradasLote->unionAll($ajustesTraslados), 'movimientos')
            ->select('movimientos.*');
    }
}

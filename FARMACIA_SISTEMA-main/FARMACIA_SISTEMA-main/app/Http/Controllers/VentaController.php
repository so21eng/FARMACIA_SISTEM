<?php

namespace App\Http\Controllers;

use App\Models\CajaMovimiento;
use App\Models\CajaSesion;
use App\Models\Cliente;
use App\Models\InventarioMovimiento;
use App\Models\Producto;
use App\Models\UbicacionFisica;
use App\Models\Venta;
use App\Models\VentaDetalle;
use App\Services\InventoryStock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class VentaController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'desde' => ['nullable', 'date_format:Y-m-d'],
            'hasta' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:desde'],
        ]);

        $query = Venta::query()
            ->with(['cliente:id,nombres_apellidos', 'usuario:id,name'])
            ->orderByDesc('vendida_en');

        if ($request->filled('desde')) {
            $query->whereDate('vendida_en', '>=', $request->input('desde'));
        }

        if ($request->filled('hasta')) {
            $query->whereDate('vendida_en', '<=', $request->input('hasta'));
        }

        $totalVentas = (clone $query)->sum('total');
        $cantidadVentas = (clone $query)->count();
        $ventas = $query->paginate(15)->withQueryString();

        return view('admin.ventas.index', [
            'ventas' => $ventas,
            'totalVentas' => $totalVentas,
            'cantidadVentas' => $cantidadVentas,
        ]);
    }

    public function create(InventoryStock $stock)
    {
        $productos = Producto::query()
            ->orderBy('nombre_comercial')
            ->get(['id', 'codigo_producto', 'nombre_comercial', 'precio_venta']);

        $productosVendibles = $productos
            ->filter(fn ($producto) => (float) $producto->precio_venta > 0)
            ->values();

        $locations = UbicacionFisica::query()
            ->with('sucursal:id,nombre')
            ->orderBy('sucursal_id')
            ->orderBy('nombre')
            ->get();

        $locationOptions = collect([['id' => null, 'label' => 'Stock sin ubicación asignada']])
            ->concat($locations->map(fn ($location) => [
                'id' => $location->id,
                'label' => ($location->sucursal->nombre ?? 'Sucursal') . ' — ' . $location->nombre,
            ]));

        $availability = [];
        $productosJs = [];

        foreach ($productos as $producto) {
            $stockPorUbicacion = [];
            foreach ($locationOptions as $location) {
                $key = (string) ($location['id'] ?? 'none');
                $qty = (float) $stock->quantity($producto->id, $location['id']);
                $availability[$producto->id][$key] = $qty;
                $stockPorUbicacion[$key] = $qty;
            }

            $productosJs[] = [
                'id' => $producto->id,
                'codigo' => $producto->codigo_producto,
                'nombre' => $producto->nombre_comercial,
                'precio' => (float) $producto->precio_venta,
                'vendible' => (float) $producto->precio_venta > 0,
                'stock_por_ubicacion' => $stockPorUbicacion,
            ];
        }

        $sesionAbierta = CajaSesion::query()
            ->with('caja')
            ->where('user_id', auth()->id())
            ->where('estado', 'abierta')
            ->first();

        return view('admin.ventas.form', [
            'productos' => $productos,
            'productosVendibles' => $productosVendibles,
            'productosJs' => $productosJs,
            'clientes' => Cliente::query()->orderBy('nombres_apellidos')->get(['id', 'nombres_apellidos', 'ci_nit']),
            'locations' => $locations,
            'locationOptions' => $locationOptions,
            'availability' => $availability,
            'sesionAbierta' => $sesionAbierta,
        ]);
    }

    public function store(Request $request, InventoryStock $stock)
    {
        $data = $this->validateWithBag('sale', $request, [
            'cliente_id' => ['nullable', 'integer', 'exists:clientes,id'],
            'ubicacion_fisica_id' => ['nullable', 'integer', 'exists:ubicaciones_fisicas,id'],
            'metodo_pago' => ['required', 'in:efectivo,tarjeta,transferencia'],
            'productos' => ['required', 'array', 'min:1'],
            'productos.*.id' => ['required', 'integer', 'exists:productos,id'],
            'productos.*.cantidad' => ['required', 'numeric', 'decimal:0,3', 'gt:0', 'max:999999999'],
        ], [
            'cliente_id.exists' => 'El cliente seleccionado no existe.',
            'metodo_pago.required' => 'Selecciona el método de pago.',
            'productos.required' => 'Agrega por lo menos un producto a la venta.',
            'productos.min' => 'Agrega por lo menos un producto a la venta.',
            'productos.*.id.required' => 'Selecciona un producto válido en cada fila.',
            'productos.*.id.exists' => 'Uno de los productos seleccionados no existe.',
            'productos.*.cantidad.required' => 'Ingresa una cantidad para cada producto.',
            'productos.*.cantidad.gt' => 'La cantidad debe ser mayor que cero.',
            'productos.*.cantidad.decimal' => 'La cantidad admite como máximo tres decimales.',
        ]);

        // Consolidar filas con el mismo producto sumando cantidades
        $itemsConsolidados = [];
        foreach ($data['productos'] as $item) {
            $prodId = (int) $item['id'];
            $cant = (float) $item['cantidad'];
            $itemsConsolidados[$prodId] = ($itemsConsolidados[$prodId] ?? 0) + $cant;
        }

        $locationId = isset($data['ubicacion_fisica_id']) && $data['ubicacion_fisica_id'] !== ''
            ? (int) $data['ubicacion_fisica_id']
            : null;

        $sale = DB::transaction(function () use ($data, $itemsConsolidados, $locationId, $stock) {
            $session = CajaSesion::query()
                ->where('user_id', auth()->id())
                ->where('estado', 'abierta')
                ->lockForUpdate()
                ->first();

            if (!$session) {
                throw ValidationException::withMessages([
                    'caja' => 'Abre una caja antes de registrar ventas.',
                ])->errorBag('sale');
            }

            $lineData = [];
            $total = 0;

            foreach ($itemsConsolidados as $productId => $cantidadSolicitada) {
                $product = Producto::query()->lockForUpdate()->findOrFail($productId);

                if (!$product->precio_venta || (float) $product->precio_venta <= 0) {
                    throw ValidationException::withMessages([
                        'productos' => 'Define un precio de venta para ' . $product->nombre_comercial . ' antes de venderlo.',
                    ])->errorBag('sale');
                }

                $allocations = $stock->allocate((int) $product->id, $locationId, $cantidadSolicitada);
                if ($allocations === null) {
                    throw ValidationException::withMessages([
                        'productos' => 'Existencias insuficientes o vencidas para ' . $product->nombre_comercial . ' en la ubicación elegida.',
                    ])->errorBag('sale');
                }

                $lineSubtotal = round(
                    collect($allocations)->sum(
                        fn (array $allocation) => round($allocation['cantidad'] * (float) $product->precio_venta, 2)
                    ),
                    2
                );

                $total += $lineSubtotal;

                $lineData[] = [
                    'producto' => $product,
                    'cantidad' => $cantidadSolicitada,
                    'precio' => (float) $product->precio_venta,
                    'subtotal' => $lineSubtotal,
                    'allocations' => $allocations,
                ];
            }

            $sale = Venta::create([
                'caja_sesion_id' => $session->id,
                'cliente_id' => $data['cliente_id'] ?? null,
                'ubicacion_fisica_id' => $locationId,
                'user_id' => auth()->id(),
                'codigo' => 'VTA-' . now()->format('Ymd-His') . '-' . Str::upper(Str::random(5)),
                'vendida_en' => now(),
                'metodo_pago' => $data['metodo_pago'],
                'total' => round($total, 2),
                'estado' => 'completada',
            ]);

            foreach ($lineData as $line) {
                foreach ($line['allocations'] as $allocation) {
                    VentaDetalle::create([
                        'venta_id' => $sale->id,
                        'producto_id' => $line['producto']->id,
                        'lote_producto_id' => $allocation['lote_producto_id'],
                        'cantidad' => $allocation['cantidad'],
                        'precio_unitario' => $line['precio'],
                        'subtotal' => round($allocation['cantidad'] * $line['precio'], 2),
                    ]);

                    InventarioMovimiento::create([
                        'producto_id' => $line['producto']->id,
                        'lote_producto_id' => $allocation['lote_producto_id'],
                        'ubicacion_fisica_id' => $locationId,
                        'venta_id' => $sale->id,
                        'user_id' => auth()->id(),
                        'tipo' => 'venta_salida',
                        'cantidad' => $allocation['cantidad'],
                        'observacion' => 'Venta ' . $sale->codigo,
                    ]);
                }
            }

            if ($sale->metodo_pago === 'efectivo') {
                CajaMovimiento::create([
                    'caja_sesion_id' => $session->id,
                    'venta_id' => $sale->id,
                    'user_id' => auth()->id(),
                    'tipo' => 'venta',
                    'monto' => $sale->total,
                    'metodo_pago' => 'efectivo',
                    'concepto' => 'Venta ' . $sale->codigo,
                ]);
            }

            return $sale;
        });

        return redirect()
            ->route('admin.ventas.show', $sale)
            ->with('success', 'Venta registrada correctamente.');
    }

    public function show(Venta $venta)
    {
        $venta->load(['cliente', 'usuario', 'detalles.producto', 'sesion.caja']);

        return view('admin.ventas.show', compact('venta'));
    }
}
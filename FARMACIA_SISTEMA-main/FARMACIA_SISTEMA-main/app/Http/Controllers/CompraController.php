<?php

namespace App\Http\Controllers;

use App\Models\Compra;
use App\Models\CompraDetalle;
use App\Models\CajaMovimiento;
use App\Models\CajaSesion;
use App\Models\Lote;
use App\Models\Producto;
use App\Models\Proveedor;
use App\Models\UbicacionFisica;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CompraController extends Controller
{
    public function index()
    {
        $compras = Compra::query()
            ->with(['proveedor:id,nombre', 'usuario:id,name'])
            ->withCount('detalles')
            ->orderByDesc('comprada_en')
            ->paginate(15);

        return view('admin.compras.index', compact('compras'));
    }

    public function create()
    {
        return view('admin.compras.form', [
            'proveedores' => Proveedor::query()->orderBy('nombre')->get(['id', 'nombre']),
            'productos' => Producto::query()->orderBy('nombre_comercial')->get(['id', 'codigo_producto', 'nombre_comercial']),
            'ubicaciones' => UbicacionFisica::query()->with('sucursal:id,nombre')->orderBy('nombre')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validateWithBag('purchase', $request, [
            'proveedor_id' => ['required', 'integer', 'exists:proveedores,id'],
            'codigo' => ['required', 'string', 'max:60', 'unique:compras,codigo'],
            'comprada_en' => ['required', 'date'],
            'metodo_pago' => ['required', 'in:pendiente,efectivo,tarjeta,transferencia'],
            'observacion' => ['nullable', 'string', 'max:1000'],
            'ubicacion_fisica_id' => ['nullable', 'integer', 'exists:ubicaciones_fisicas,id'],
            'productos' => ['required', 'array', 'min:1'],
            'productos.*.id' => ['required', 'integer', 'distinct', 'exists:productos,id'],
            'productos.*.cantidad' => ['required', 'numeric', 'gt:0', 'max:999999999'],
            'productos.*.costo_unitario' => ['required', 'numeric', 'gt:0', 'max:999999999'],
            'productos.*.fecha_vencimiento' => ['required', 'date', 'after:today'],
        ], [
            'proveedor_id.required' => 'Selecciona un proveedor.',
            'codigo.required' => 'El número de compra es obligatorio.',
            'codigo.unique' => 'Ese número de compra ya fue registrado.',
            'productos.required' => 'Agrega por lo menos un producto a la compra.',
            'productos.min' => 'Agrega por lo menos un producto a la compra.',
            'productos.*.cantidad.gt' => 'La cantidad debe ser mayor que cero.',
            'productos.*.costo_unitario.required' => 'Indica el costo unitario de cada producto.',
            'productos.*.fecha_vencimiento.after' => 'La fecha de vencimiento debe ser posterior a hoy.',
        ]);

        $locationId = isset($data['ubicacion_fisica_id']) ? (int) $data['ubicacion_fisica_id'] : null;
        $purchase = DB::transaction(function () use ($data, $locationId) {
            $total = collect($data['productos'])->sum(
                fn (array $item) => round((float) $item['cantidad'] * (float) $item['costo_unitario'], 2)
            );
            $session = null;
            if ($data['metodo_pago'] === 'efectivo') {
                $session = CajaSesion::query()
                    ->where('user_id', auth()->id())
                    ->where('estado', 'abierta')
                    ->lockForUpdate()
                    ->first();
                if (!$session) {
                    return null;
                }
            }

            $compra = Compra::create([
                'proveedor_id' => $data['proveedor_id'],
                'user_id' => auth()->id(),
                'codigo' => trim($data['codigo']),
                'comprada_en' => $data['comprada_en'],
                'total' => round($total, 2),
                'metodo_pago' => $data['metodo_pago'],
                'observacion' => $data['observacion'] ?? null,
            ]);

            foreach ($data['productos'] as $item) {
                $producto = Producto::query()->lockForUpdate()->findOrFail($item['id']);
                $lote = Lote::create([
                    'proveedor_id' => $compra->proveedor_id,
                    'codigo' => 'C-' . $compra->id . '-' . $producto->id . '-' . Str::upper(Str::random(5)),
                    'fecha_vencimiento' => $item['fecha_vencimiento'],
                    'descripcion' => 'Compra ' . $compra->codigo,
                ]);
                $lote->productos()->attach($producto->id, [
                    'cantidad' => $item['cantidad'],
                    'costo_unitario' => $item['costo_unitario'],
                    'ubicacion_fisica_id' => $locationId,
                ]);

                CompraDetalle::create([
                    'compra_id' => $compra->id,
                    'producto_id' => $producto->id,
                    'lote_id' => $lote->id,
                    'cantidad' => $item['cantidad'],
                    'costo_unitario' => $item['costo_unitario'],
                    'subtotal' => round((float) $item['cantidad'] * (float) $item['costo_unitario'], 2),
                ]);
            }

            if ($session) {
                CajaMovimiento::create([
                    'caja_sesion_id' => $session->id,
                    'compra_id' => $compra->id,
                    'user_id' => auth()->id(),
                    'tipo' => 'compra',
                    'monto' => $compra->total,
                    'metodo_pago' => 'efectivo',
                    'concepto' => 'Compra ' . $compra->codigo,
                ]);
            }

            return $compra;
        });

        if (!$purchase) {
            return back()->withErrors([
                'metodo_pago' => 'Para pagar la compra en efectivo, primero debes abrir una caja.',
            ], 'purchase')->withInput();
        }

        return redirect()->route('admin.compras.show', $purchase)->with('success', 'Compra registrada e inventario actualizado.');
    }

    public function show(Compra $compra)
    {
        $compra->load(['proveedor', 'usuario', 'detalles.producto', 'detalles.lote']);

        return view('admin.compras.show', compact('compra'));
    }
}

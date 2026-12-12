<?php

namespace App\Http\Controllers;

use App\Models\Lote;
use App\Models\Producto;
use App\Models\Proveedor;
use App\Models\UbicacionFisica;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LoteController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $lotes = Lote::query()
            ->with(['proveedor:id,nombre', 'productos:id,nombre_comercial'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where('codigo', 'like', '%' . $search . '%')
                    ->orWhereHas('proveedor', fn ($query) => $query->where('nombre', 'like', '%' . $search . '%'));
            })
            ->orderBy('fecha_vencimiento')
            ->orderBy('codigo')
            ->paginate(10)
            ->withQueryString();

        return view('admin.lotes.index', compact('lotes', 'search'));
    }

    public function create()
    {
        return view('admin.lotes.form', $this->formData());
    }

    public function store(Request $request)
    {
        $data = $this->validatedData($request);
        $ubicacionFisicaId = isset($data['ubicacion_fisica_id']) ? (int) $data['ubicacion_fisica_id'] : null;
        $productos = $this->productPivotData($data['productos'], $ubicacionFisicaId);
        unset($data['productos']);
        unset($data['ubicacion_fisica_id']);

        $lote = Lote::create($data);
        $lote->productos()->sync($productos);

        return redirect()->route('admin.lotes.index')->with('success', 'Lote creado correctamente.');
    }

    private function validatedData(Request $request): array
    {
        $request->merge([
            'codigo' => trim((string) $request->input('codigo', '')),
            'descripcion' => trim((string) $request->input('descripcion', '')),
        ]);

        return $this->validateWithBag('lot', $request, [
            'proveedor_id' => ['required', 'integer', 'exists:proveedores,id'],
            'codigo' => [
                'required',
                'string',
                'max:80',
                Rule::unique('lotes')->where('proveedor_id', $request->input('proveedor_id')),
            ],
            'fecha_vencimiento' => ['required', 'date'],
            'descripcion' => ['nullable', 'string', 'max:1000'],
            'ubicacion_fisica_id' => ['nullable', 'integer', 'exists:ubicaciones_fisicas,id'],
            'productos' => ['required', 'array', 'min:1'],
            'productos.*.id' => ['required', 'integer', 'distinct', 'exists:productos,id'],
            'productos.*.cantidad' => ['required', 'numeric', 'gt:0', 'max:999999999'],
            'productos.*.costo_unitario' => ['nullable', 'numeric', 'min:0', 'max:999999999'],
        ], [
            'proveedor_id.required' => 'Selecciona un proveedor.',
            'proveedor_id.exists' => 'El proveedor seleccionado no existe.',
            'codigo.required' => 'El código del lote es obligatorio.',
            'codigo.unique' => 'Ese código ya existe para el proveedor seleccionado.',
            'fecha_vencimiento.required' => 'Indica la fecha de vencimiento.',
            'productos.required' => 'Selecciona al menos un producto para el lote.',
            'productos.min' => 'Selecciona al menos un producto para el lote.',
            'productos.*.id.exists' => 'Uno de los productos seleccionados no existe.',
            'productos.*.cantidad.required' => 'Indica la cantidad para cada producto seleccionado.',
            'productos.*.cantidad.gt' => 'La cantidad debe ser mayor que cero.',
            'productos.*.costo_unitario.min' => 'El costo unitario no puede ser negativo.',
        ]);
    }

    private function productPivotData(array $productos, ?int $ubicacionFisicaId): array
    {
        $pivot = [];

        foreach ($productos as $producto) {
            $pivot[$producto['id']] = [
                'cantidad' => $producto['cantidad'],
                'costo_unitario' => $producto['costo_unitario'] ?? null,
                'ubicacion_fisica_id' => $ubicacionFisicaId,
            ];
        }

        return $pivot;
    }

    private function formData(): array
    {
        return [
            'proveedores' => Proveedor::query()->orderBy('nombre')->get(['id', 'nombre']),
            'productos' => Producto::query()->orderBy('nombre_comercial')->get(['id', 'codigo_producto', 'nombre_comercial']),
            'ubicaciones' => UbicacionFisica::query()->with('sucursal:id,nombre')->orderBy('nombre')->get(),
        ];
    }
}

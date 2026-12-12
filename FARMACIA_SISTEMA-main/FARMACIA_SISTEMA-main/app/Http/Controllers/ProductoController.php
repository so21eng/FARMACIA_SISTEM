<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\FormaFarmaceutica;
use App\Models\Laboratorio;
use App\Models\Presentacion;
use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProductoController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $productos = Producto::query()
            ->with(['categoria:id,nombre', 'laboratorio:id,nombre', 'formaFarmaceutica:id,nombre', 'presentacion:id,nombre,unidad'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('codigo_producto', 'like', '%' . $search . '%')
                        ->orWhere('codigo_barra', 'like', '%' . $search . '%')
                        ->orWhere('nombre_comercial', 'like', '%' . $search . '%')
                        ->orWhere('nombre_generico', 'like', '%' . $search . '%');
                });
            })
            ->orderBy('nombre_comercial')
            ->paginate(10)
            ->withQueryString();

        return view('admin.productos.index', compact('productos', 'search'));
    }

    public function create()
    {
        return view('admin.productos.form', $this->formData(new Producto()));
    }

    public function store(Request $request)
    {
        $data = $this->validatedData($request);
        $data['usa_receta'] = $request->boolean('usa_receta');

        if ($request->hasFile('imagen')) {
            $data['imagen'] = $request->file('imagen')->store('productos', 'public');
        }

        Producto::create($data);

        return redirect()->route('admin.productos.index')->with('success', 'Producto creado correctamente.');
    }

    public function edit(Producto $producto)
    {
        return view('admin.productos.form', $this->formData($producto));
    }

    public function update(Request $request, Producto $producto)
    {
        $data = $this->validatedData($request, $producto);
        $data['usa_receta'] = $request->boolean('usa_receta');
        $imagenAnterior = $producto->imagen;

        if ($request->hasFile('imagen')) {
            $data['imagen'] = $request->file('imagen')->store('productos', 'public');
        }

        $producto->update($data);

        if (isset($data['imagen']) && $imagenAnterior && Storage::disk('public')->exists($imagenAnterior)) {
            Storage::disk('public')->delete($imagenAnterior);
        }

        return redirect()->route('admin.productos.index')->with('success', 'Producto actualizado correctamente.');
    }

    public function destroy(Producto $producto)
    {
        $lotesAsociados = $producto->lotes()->count();

        if ($lotesAsociados > 0) {
            return redirect()->route('admin.productos.index')
                ->with('deleteBlocked', [
                    'product' => $producto->nombre_comercial,
                    'relations' => [
                        [
                            'count' => $lotesAsociados,
                            'label' => $lotesAsociados === 1 ? 'lote asociado' : 'lotes asociados',
                        ],
                    ],
                ]);
        }

        $imagen = $producto->imagen;
        $producto->delete();

        if ($imagen && Storage::disk('public')->exists($imagen)) {
            Storage::disk('public')->delete($imagen);
        }

        return redirect()->route('admin.productos.index')->with('success', 'Producto eliminado correctamente.');
    }

    private function validatedData(Request $request, ?Producto $producto = null): array
    {
        foreach (['codigo_producto', 'codigo_barra', 'nombre_comercial', 'nombre_generico', 'concentracion', 'accion_terapeutica', 'unidad_medida'] as $field) {
            $value = trim((string) $request->input($field, ''));
            $request->merge([$field => in_array($field, ['codigo_barra', 'concentracion', 'accion_terapeutica', 'unidad_medida'], true) && $value === '' ? null : $value]);
        }

        return $this->validateWithBag('product', $request, [
            'categoria_id' => ['required', 'integer', 'exists:categorias,id'],
            'laboratorio_id' => ['nullable', 'integer', 'exists:laboratorios,id'],
            'forma_farmaceutica_id' => ['nullable', 'integer', 'exists:forma_farmaceuticas,id'],
            'presentacion_id' => ['nullable', 'integer', 'exists:presentacions,id'],
            'codigo_producto' => ['required', 'string', 'max:50', Rule::unique('productos')->ignore($producto?->id)],
            'codigo_barra' => ['nullable', 'string', 'max:50', Rule::unique('productos')->ignore($producto?->id)],
            'nombre_comercial' => ['required', 'string', 'max:255'],
            'nombre_generico' => ['required', 'string', 'max:255'],
            'concentracion' => ['nullable', 'string', 'max:100'],
            'accion_terapeutica' => ['nullable', 'string', 'max:255'],
            'unidad_medida' => ['nullable', 'string', 'max:50'],
            'usa_receta' => ['nullable', 'boolean'],
            'imagen' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'precio_venta' => ['nullable', 'numeric', 'min:0', 'max:999999999'],
        ], [
            'categoria_id.required' => 'Selecciona una categoría.',
            'categoria_id.exists' => 'La categoría seleccionada no existe.',
            'codigo_producto.required' => 'El código del producto es obligatorio.',
            'codigo_producto.unique' => 'Ese código de producto ya está registrado.',
            'codigo_barra.unique' => 'Ese código de barras ya está registrado.',
            'nombre_comercial.required' => 'El nombre comercial es obligatorio.',
            'nombre_generico.required' => 'El nombre genérico es obligatorio.',
        ]);
    }

    private function formData(Producto $producto): array
    {
        return [
            'producto' => $producto,
            'categorias' => Categoria::query()->orderBy('nombre')->get(['id', 'nombre']),
            'laboratorios' => Laboratorio::query()->orderBy('nombre')->get(['id', 'nombre']),
            'formas' => FormaFarmaceutica::query()->orderBy('nombre')->get(['id', 'nombre']),
            'presentaciones' => Presentacion::query()->orderBy('nombre')->get(['id', 'nombre', 'unidad']),
        ];
    }
}

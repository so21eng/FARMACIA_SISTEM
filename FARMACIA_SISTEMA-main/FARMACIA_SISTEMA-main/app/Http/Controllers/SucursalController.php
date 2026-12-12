<?php

namespace App\Http\Controllers;

use App\Models\Sucursal;
use Illuminate\Http\Request;

class SucursalController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $search = is_string($search) ? trim($search) : '';
        $normalizedSearch = preg_replace('/\s+/', '', mb_strtolower($search));

        $sucursales = Sucursal::query()
            ->when($normalizedSearch !== '', function ($query) use ($normalizedSearch) {
                $query->where(function ($query) use ($normalizedSearch) {
                    $query->whereRaw("LOWER(REPLACE(nombre, ' ', '')) LIKE ?", ['%' . $normalizedSearch . '%'])
                        ->orWhereRaw("LOWER(REPLACE(direccion, ' ', '')) LIKE ?", ['%' . $normalizedSearch . '%'])
                        ->orWhereRaw("LOWER(REPLACE(COALESCE(telefono, ''), ' ', '')) LIKE ?", ['%' . $normalizedSearch . '%']);
                });
            })
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.sucursales.index', compact('sucursales', 'search'));
    }

    public function store(Request $request)
    {
        $request->merge([
            'nombre' => trim((string) $request->input('nombre', '')),
            'direccion' => trim((string) $request->input('direccion', '')),
            'telefono' => trim((string) $request->input('telefono', '')),
        ]);

        $validated = $this->validateWithBag('createSucursal', $request, [
            'nombre' => ['required', 'string', 'max:150'],
            'direccion' => ['required', 'string'],
            'telefono' => ['nullable', 'string', 'max:50'],
            'estado' => ['required', 'boolean'],
        ], [
            'nombre.required' => 'El nombre de la sucursal es obligatorio.',
            'nombre.max' => 'El nombre no puede superar los 150 caracteres.',
            'direccion.required' => 'La dirección es obligatoria.',
            'telefono.max' => 'El teléfono no puede superar los 50 caracteres.',
            'estado.required' => 'Selecciona el estado de la sucursal.',
            'estado.boolean' => 'El estado seleccionado no es válido.',
        ]);

        Sucursal::create($validated);

        return redirect()->route('admin.sucursales.index')->with('success', 'Sucursal creada correctamente.');
    }

    public function update(Request $request, Sucursal $sucursal)
    {
        $request->merge([
            'sucursal_id' => $sucursal->id,
            'nombre' => trim((string) $request->input('nombre', '')),
            'direccion' => trim((string) $request->input('direccion', '')),
            'telefono' => trim((string) $request->input('telefono', '')),
        ]);

        $validated = $this->validateWithBag('updateSucursal', $request, [
            'nombre' => ['required', 'string', 'max:150'],
            'direccion' => ['required', 'string'],
            'telefono' => ['nullable', 'string', 'max:50'],
            'estado' => ['required', 'boolean'],
        ], [
            'nombre.required' => 'El nombre de la sucursal es obligatorio.',
            'nombre.max' => 'El nombre no puede superar los 150 caracteres.',
            'direccion.required' => 'La dirección es obligatoria.',
            'telefono.max' => 'El teléfono no puede superar los 50 caracteres.',
            'estado.required' => 'Selecciona el estado de la sucursal.',
            'estado.boolean' => 'El estado seleccionado no es válido.',
        ]);

        $sucursal->update($validated);

        return redirect()->route('admin.sucursales.index')->with('success', 'Sucursal actualizada correctamente.');
    }

    public function destroy(Sucursal $sucursal)
    {
        $sucursal->delete();

        return redirect()->route('admin.sucursales.index')->with('success', 'Sucursal eliminada correctamente.');
    }
}

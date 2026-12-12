<?php

namespace App\Http\Controllers;

use App\Models\Sucursal;
use App\Models\UbicacionFisica;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UbicacionFisicaController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $search = is_string($search) ? trim($search) : '';
        $normalizedSearch = preg_replace('/\s+/', '', mb_strtolower($search));

        $ubicaciones = UbicacionFisica::query()
            ->with('sucursal:id,nombre')
            ->when($normalizedSearch !== '', function ($query) use ($normalizedSearch) {
                $term = '%' . $normalizedSearch . '%';
                $query->where(function ($query) use ($term) {
                    $query->whereRaw("LOWER(REPLACE(nombre, ' ', '')) LIKE ?", [$term])
                        ->orWhereRaw("LOWER(REPLACE(COALESCE(descripcion, ''), ' ', '')) LIKE ?", [$term])
                        ->orWhereHas('sucursal', function ($query) use ($term) {
                            $query->whereRaw("LOWER(REPLACE(nombre, ' ', '')) LIKE ?", [$term]);
                        });
                });
            })
            ->orderBy('sucursal_id')
            ->orderBy('nombre')
            ->paginate(10)
            ->withQueryString();

        $sucursales = Sucursal::query()->orderBy('nombre')->get(['id', 'nombre']);

        return view('admin.ubicaciones.index', compact('ubicaciones', 'sucursales', 'search'));
    }

    public function store(Request $request)
    {
        $request->merge([
            'nombre' => trim((string) $request->input('nombre', '')),
            'descripcion' => trim((string) $request->input('descripcion', '')),
        ]);

        $validated = $this->validateWithBag('createUbicacion', $request, [
            'sucursal_id' => ['required', 'integer', 'exists:sucursales,id'],
            'nombre' => [
                'required',
                'string',
                'max:150',
                Rule::unique('ubicaciones_fisicas')->where('sucursal_id', $request->input('sucursal_id')),
            ],
            'descripcion' => ['nullable', 'string', 'max:1000'],
        ], [
            'sucursal_id.required' => 'Selecciona una sucursal.',
            'sucursal_id.exists' => 'La sucursal seleccionada no existe.',
            'nombre.required' => 'El nombre de la ubicación es obligatorio.',
            'nombre.unique' => 'Ya existe una ubicación con ese nombre en la sucursal seleccionada.',
            'descripcion.max' => 'La descripción no puede superar los 1000 caracteres.',
        ]);

        UbicacionFisica::create($validated);

        return redirect()->route('admin.ubicaciones.index')->with('success', 'Ubicación física creada correctamente.');
    }

    public function update(Request $request, UbicacionFisica $ubicacion)
    {
        $request->merge([
            'ubicacion_id' => $ubicacion->id,
            'nombre' => trim((string) $request->input('nombre', '')),
            'descripcion' => trim((string) $request->input('descripcion', '')),
        ]);

        $validated = $this->validateWithBag('updateUbicacion', $request, [
            'sucursal_id' => ['required', 'integer', 'exists:sucursales,id'],
            'nombre' => [
                'required',
                'string',
                'max:150',
                Rule::unique('ubicaciones_fisicas')
                    ->where('sucursal_id', $request->input('sucursal_id'))
                    ->ignore($ubicacion->id),
            ],
            'descripcion' => ['nullable', 'string', 'max:1000'],
        ], [
            'sucursal_id.required' => 'Selecciona una sucursal.',
            'sucursal_id.exists' => 'La sucursal seleccionada no existe.',
            'nombre.required' => 'El nombre de la ubicación es obligatorio.',
            'nombre.unique' => 'Ya existe una ubicación con ese nombre en la sucursal seleccionada.',
            'descripcion.max' => 'La descripción no puede superar los 1000 caracteres.',
        ]);

        $ubicacion->update($validated);

        return redirect()->route('admin.ubicaciones.index')->with('success', 'Ubicación física actualizada correctamente.');
    }

    public function destroy(UbicacionFisica $ubicacion)
    {
        $ubicacion->delete();

        return redirect()->route('admin.ubicaciones.index')->with('success', 'Ubicación física eliminada correctamente.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Laboratorio;
use Illuminate\Http\Request;

class LaboratorioController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $search = is_string($search) ? trim($search) : '';
        $normalizedSearch = preg_replace('/\s+/', '', mb_strtolower($search));

        $laboratorios = Laboratorio::query()
            ->when($normalizedSearch !== '', function ($query) use ($normalizedSearch) {
                $query->whereRaw("LOWER(REPLACE(nombre, ' ', '')) LIKE ?", ['%' . $normalizedSearch . '%']);
            })
            ->orderBy('nombre')
            ->paginate(10)
            ->withQueryString();

        return view('admin.laboratorios.index', compact('laboratorios', 'search'));
    }

    public function store(Request $request)
    {
        $request->merge([
            'nombre' => trim((string) $request->input('nombre', '')),
        ]);

        $validated = $this->validateWithBag('createLaboratorio', $request, [
            'nombre' => [
                'required',
                'string',
                'max:150',
                function ($attribute, $value, $fail) {
                    if (Laboratorio::query()->whereRaw('LOWER(TRIM(nombre)) = LOWER(?)', [$value])->exists()) {
                        $fail('Este laboratorio ya está registrado.');
                    }
                },
            ],
        ], [
            'nombre.required' => 'El nombre del laboratorio es obligatorio.',
            'nombre.max' => 'El nombre no puede superar los 150 caracteres.',
        ]);

        Laboratorio::create($validated);

        return redirect()->route('admin.laboratorios.index')->with('success', 'Laboratorio creado correctamente.');
    }

    public function update(Request $request, Laboratorio $laboratorio)
    {
        $request->merge([
            'laboratorio_id' => $laboratorio->id,
            'nombre' => trim((string) $request->input('nombre', '')),
        ]);

        $validated = $this->validateWithBag('updateLaboratorio', $request, [
            'nombre' => [
                'required',
                'string',
                'max:150',
                function ($attribute, $value, $fail) use ($laboratorio) {
                    if (Laboratorio::query()
                        ->whereRaw('LOWER(TRIM(nombre)) = LOWER(?)', [$value])
                        ->where('id', '!=', $laboratorio->id)
                        ->exists()) {
                        $fail('Este laboratorio ya está registrado.');
                    }
                },
            ],
        ], [
            'nombre.required' => 'El nombre del laboratorio es obligatorio.',
            'nombre.max' => 'El nombre no puede superar los 150 caracteres.',
        ]);

        $laboratorio->update($validated);

        return redirect()->route('admin.laboratorios.index')->with('success', 'Laboratorio actualizado correctamente.');
    }

    public function destroy(Laboratorio $laboratorio)
    {
        $laboratorio->delete();

        return redirect()->route('admin.laboratorios.index')->with('success', 'Laboratorio eliminado correctamente.');
    }
}

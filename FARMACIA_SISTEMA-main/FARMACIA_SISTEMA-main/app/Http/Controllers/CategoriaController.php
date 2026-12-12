<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $search = is_string($search) ? trim($search) : '';
        $normalizedSearch = preg_replace('/\s+/', '', mb_strtolower($search));

        $categorias = Categoria::query()
            ->when($normalizedSearch !== '', function ($query) use ($normalizedSearch) {
                $query->whereRaw("LOWER(REPLACE(nombre, ' ', '')) LIKE ?", ['%' . $normalizedSearch . '%']);
            })
            ->orderBy('nombre')
            ->paginate(10)
            ->withQueryString();

        return view('admin.categorias.index', compact('categorias', 'search'));
    }

    public function store(Request $request)
    {
        $request->merge([
            'nombre' => trim((string) $request->input('nombre', '')),
        ]);

        $validated = $this->validateWithBag('createCategoria', $request, [
            'nombre' => [
                'required',
                'string',
                'max:150',
                function ($attribute, $value, $fail) {
                    if (Categoria::query()->whereRaw('LOWER(TRIM(nombre)) = LOWER(?)', [$value])->exists()) {
                        $fail('Esta categoría ya está registrada.');
                    }
                },
            ],
        ], [
            'nombre.required' => 'El nombre de la categoría es obligatorio.',
            'nombre.max' => 'El nombre no puede superar los 150 caracteres.',
        ]);

        Categoria::create($validated);

        return redirect()->route('admin.categorias.index')->with('success', 'Categoría creada correctamente.');
    }

    public function update(Request $request, Categoria $categoria)
    {
        $request->merge([
            'categoria_id' => $categoria->id,
            'nombre' => trim((string) $request->input('nombre', '')),
        ]);

        $validated = $this->validateWithBag('updateCategoria', $request, [
            'nombre' => [
                'required',
                'string',
                'max:150',
                function ($attribute, $value, $fail) use ($categoria) {
                    if (Categoria::query()
                        ->whereRaw('LOWER(TRIM(nombre)) = LOWER(?)', [$value])
                        ->where('id', '!=', $categoria->id)
                        ->exists()) {
                        $fail('Esta categoría ya está registrada.');
                    }
                },
            ],
        ], [
            'nombre.required' => 'El nombre de la categoría es obligatorio.',
            'nombre.max' => 'El nombre no puede superar los 150 caracteres.',
        ]);

        $categoria->update($validated);

        return redirect()->route('admin.categorias.index')->with('success', 'Categoría actualizada correctamente.');
    }

    public function destroy(Categoria $categoria)
    {
        $categoria->delete();

        return redirect()->route('admin.categorias.index')->with('success', 'Categoría eliminada correctamente.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Presentacion;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PresentacionController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $presentaciones = Presentacion::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where('nombre', 'like', '%' . $search . '%')
                    ->orWhere('unidad', 'like', '%' . $search . '%');
            })
            ->orderBy('nombre')
            ->paginate(10)
            ->withQueryString();

        return view('admin.catalogos.simple', [
            'title' => 'Presentaciones',
            'singular' => 'presentación',
            'items' => $presentaciones,
            'search' => $search,
            'routePrefix' => 'admin.presentaciones',
            'fields' => [
                ['name' => 'nombre', 'label' => 'Nombre', 'type' => 'text', 'required' => true],
                ['name' => 'unidad', 'label' => 'Unidad / contenido', 'type' => 'text', 'required' => false],
                ['name' => 'descripcion', 'label' => 'Descripción', 'type' => 'textarea', 'required' => false],
            ],
        ]);
    }

    public function store(Request $request)
    {
        $request->merge([
            'nombre' => trim((string) $request->input('nombre', '')),
            'unidad' => trim((string) $request->input('unidad', '')),
            'descripcion' => trim((string) $request->input('descripcion', '')),
        ]);

        $data = $this->validateWithBag('createCatalogItem', $request, [
            'nombre' => ['required', 'string', 'max:150', Rule::unique('presentacions', 'nombre')],
            'unidad' => ['nullable', 'string', 'max:50'],
            'descripcion' => ['nullable', 'string', 'max:1000'],
        ]);

        Presentacion::create($data);

        return redirect()->route('admin.presentaciones.index')->with('success', 'Presentación creada correctamente.');
    }

    public function update(Request $request, Presentacion $presentacion)
    {
        $request->merge([
            'nombre' => trim((string) $request->input('nombre', '')),
            'unidad' => trim((string) $request->input('unidad', '')),
            'descripcion' => trim((string) $request->input('descripcion', '')),
        ]);

        $data = $this->validateWithBag('updateCatalogItem', $request, [
            'nombre' => ['required', 'string', 'max:150', Rule::unique('presentacions', 'nombre')->ignore($presentacion->id)],
            'unidad' => ['nullable', 'string', 'max:50'],
            'descripcion' => ['nullable', 'string', 'max:1000'],
        ]);

        $presentacion->update($data);

        return redirect()->route('admin.presentaciones.index')->with('success', 'Presentación actualizada correctamente.');
    }

    public function destroy(Presentacion $presentacion)
    {
        if ($presentacion->productos()->exists()) {
            return redirect()->route('admin.presentaciones.index')
                ->with('error', 'No se puede eliminar: hay productos que utilizan esta presentación.');
        }

        $presentacion->delete();

        return redirect()->route('admin.presentaciones.index')->with('success', 'Presentación eliminada correctamente.');
    }
}

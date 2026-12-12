<?php

namespace App\Http\Controllers;

use App\Models\FormaFarmaceutica;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FormaFarmaceuticaController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $formas = FormaFarmaceutica::query()
            ->when($search !== '', fn ($query) => $query->where('nombre', 'like', '%' . $search . '%'))
            ->orderBy('nombre')
            ->paginate(10)
            ->withQueryString();

        return view('admin.catalogos.simple', [
            'title' => 'Formas farmacéuticas',
            'singular' => 'forma farmacéutica',
            'items' => $formas,
            'search' => $search,
            'routePrefix' => 'admin.formas-farmaceuticas',
            'fields' => [['name' => 'nombre', 'label' => 'Nombre', 'type' => 'text', 'required' => true]],
        ]);
    }

    public function store(Request $request)
    {
        $request->merge(['nombre' => trim((string) $request->input('nombre', ''))]);
        $data = $this->validateWithBag('createCatalogItem', $request, [
            'nombre' => ['required', 'string', 'max:150', Rule::unique('forma_farmaceuticas', 'nombre')],
        ]);

        FormaFarmaceutica::create($data);

        return redirect()->route('admin.formas-farmaceuticas.index')->with('success', 'Forma farmacéutica creada correctamente.');
    }

    public function update(Request $request, FormaFarmaceutica $formaFarmaceutica)
    {
        $request->merge(['nombre' => trim((string) $request->input('nombre', ''))]);
        $data = $this->validateWithBag('updateCatalogItem', $request, [
            'nombre' => ['required', 'string', 'max:150', Rule::unique('forma_farmaceuticas', 'nombre')->ignore($formaFarmaceutica->id)],
        ]);

        $formaFarmaceutica->update($data);

        return redirect()->route('admin.formas-farmaceuticas.index')->with('success', 'Forma farmacéutica actualizada correctamente.');
    }

    public function destroy(FormaFarmaceutica $formaFarmaceutica)
    {
        if ($formaFarmaceutica->productos()->exists()) {
            return redirect()->route('admin.formas-farmaceuticas.index')
                ->with('error', 'No se puede eliminar: hay productos que utilizan esta forma farmacéutica.');
        }

        $formaFarmaceutica->delete();

        return redirect()->route('admin.formas-farmaceuticas.index')->with('success', 'Forma farmacéutica eliminada correctamente.');
    }
}

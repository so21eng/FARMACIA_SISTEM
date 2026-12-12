<?php

namespace App\Http\Controllers;

use App\Models\Proveedor;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProveedorController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $proveedores = Proveedor::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where('nombre', 'like', '%' . $search . '%')
                    ->orWhere('documento', 'like', '%' . $search . '%')
                    ->orWhere('contacto', 'like', '%' . $search . '%')
                    ->orWhere('email', 'like', '%' . $search . '%');
            })
            ->orderBy('nombre')
            ->paginate(10)
            ->withQueryString();

        return view('admin.proveedores.index', compact('proveedores', 'search'));
    }

    public function store(Request $request)
    {
        $data = $this->validatedData($request);
        Proveedor::create($data);

        return redirect()->route('admin.proveedores.index')->with('success', 'Proveedor creado correctamente.');
    }

    public function update(Request $request, Proveedor $proveedor)
    {
        $data = $this->validatedData($request, $proveedor);
        $proveedor->update($data);

        return redirect()->route('admin.proveedores.index')->with('success', 'Proveedor actualizado correctamente.');
    }

    public function destroy(Proveedor $proveedor)
    {
        if ($proveedor->lotes()->exists()) {
            return redirect()->route('admin.proveedores.index')
                ->with('error', 'No se puede eliminar: el proveedor está asociado a uno o más lotes.');
        }

        $proveedor->delete();

        return redirect()->route('admin.proveedores.index')->with('success', 'Proveedor eliminado correctamente.');
    }

    private function validatedData(Request $request, ?Proveedor $proveedor = null): array
    {
        foreach (['nombre', 'documento', 'contacto', 'telefono', 'email', 'direccion'] as $field) {
            $value = trim((string) $request->input($field, ''));
            $request->merge([$field => $field !== 'nombre' && $value === '' ? null : $value]);
        }

        return $this->validateWithBag($proveedor ? 'updateProveedor' : 'createProveedor', $request, [
            'nombre' => ['required', 'string', 'max:180', Rule::unique('proveedores')->ignore($proveedor?->id)],
            'documento' => ['nullable', 'string', 'max:30', Rule::unique('proveedores')->ignore($proveedor?->id)],
            'contacto' => ['nullable', 'string', 'max:150'],
            'telefono' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:180'],
            'direccion' => ['nullable', 'string', 'max:1000'],
        ], [
            'nombre.required' => 'El nombre del proveedor es obligatorio.',
            'nombre.unique' => 'Este proveedor ya está registrado.',
            'documento.unique' => 'Este documento ya está asociado a otro proveedor.',
            'email.email' => 'Ingresa un correo electrónico válido.',
        ]);
    }
}

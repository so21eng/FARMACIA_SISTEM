<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ClienteController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $clientes = Cliente::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('ci_nit', 'like', '%' . $search . '%')
                        ->orWhere('nombres_apellidos', 'like', '%' . $search . '%')
                        ->orWhere('telefono', 'like', '%' . $search . '%')
                        ->orWhere('email', 'like', '%' . $search . '%');
                });
            })
            ->orderBy('nombres_apellidos')
            ->paginate(10)
            ->withQueryString();

        return view('admin.clientes.index', compact('clientes', 'search'));
    }

    public function store(Request $request)
    {
        Cliente::create($this->validatedData($request));

        return redirect()->route('admin.clientes.index')->with('success', 'Cliente creado correctamente.');
    }

    public function update(Request $request, Cliente $cliente)
    {
        $cliente->update($this->validatedData($request, $cliente));

        return redirect()->route('admin.clientes.index')->with('success', 'Cliente actualizado correctamente.');
    }

    public function destroy(Cliente $cliente)
    {
        $cliente->delete();

        return redirect()->route('admin.clientes.index')->with('success', 'Cliente eliminado correctamente.');
    }

    private function validatedData(Request $request, ?Cliente $cliente = null): array
    {
        foreach (['ci_nit', 'nombres_apellidos', 'telefono', 'email'] as $field) {
            $value = trim((string) $request->input($field, ''));
            $request->merge([$field => $field !== 'nombres_apellidos' && $value === '' ? null : $value]);
        }

        return $this->validateWithBag($cliente ? 'updateCliente' : 'createCliente', $request, [
            'ci_nit' => ['required', 'string', 'max:30', Rule::unique('clientes')->ignore($cliente?->id)],
            'nombres_apellidos' => ['required', 'string', 'max:180'],
            'telefono' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:180'],
        ], [
            'ci_nit.required' => 'El CI/NIT es obligatorio.',
            'ci_nit.unique' => 'Este CI/NIT ya está registrado.',
            'nombres_apellidos.required' => 'El nombre y apellido son obligatorios.',
            'email.email' => 'Ingresa un correo electrónico válido.',
        ]);
    }
}

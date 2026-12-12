<?php

namespace Tests\Feature;

use App\Models\Cliente;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClienteManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_clients_can_be_created_searched_updated_and_deleted(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('admin.clientes.store'), [
                'ci_nit' => '423312910',
                'nombres_apellidos' => 'Adán Zaragoza',
                'telefono' => '',
                'email' => 'adan@example.test',
            ])
            ->assertRedirect(route('admin.clientes.index'));

        $cliente = Cliente::query()->where('ci_nit', '423312910')->firstOrFail();
        $this->assertNull($cliente->telefono);

        $this->actingAs($user)
            ->get(route('admin.clientes.index', ['search' => '423312910']))
            ->assertOk()
            ->assertSee('Adán Zaragoza')
            ->assertSee('Sin teléfono')
            ->assertSee('Ver Adán Zaragoza');

        $this->actingAs($user)
            ->put(route('admin.clientes.update', $cliente), [
                'ci_nit' => '423312910',
                'nombres_apellidos' => 'Adán Zaragoza Actualizado',
                'telefono' => '951-77-1113',
                'email' => 'adan@example.test',
                'cliente_id' => $cliente->id,
            ])
            ->assertRedirect(route('admin.clientes.index'));

        $this->assertDatabaseHas('clientes', [
            'id' => $cliente->id,
            'nombres_apellidos' => 'Adán Zaragoza Actualizado',
            'telefono' => '951-77-1113',
        ]);

        $this->actingAs($user)
            ->delete(route('admin.clientes.destroy', $cliente))
            ->assertRedirect(route('admin.clientes.index'));

        $this->assertDatabaseMissing('clientes', ['id' => $cliente->id]);
    }

    public function test_ci_nit_must_be_unique_and_client_page_requires_authentication(): void
    {
        Cliente::create([
            'ci_nit' => '123456',
            'nombres_apellidos' => 'Cliente existente',
        ]);
        $user = User::factory()->create();

        $this->actingAs($user)
            ->from(route('admin.clientes.index'))
            ->post(route('admin.clientes.store'), [
                'ci_nit' => '123456',
                'nombres_apellidos' => 'Otro cliente',
            ])
            ->assertRedirect(route('admin.clientes.index'))
            ->assertSessionHasErrorsIn('createCliente', 'ci_nit');

        $this->app['auth']->logout();

        $this->get(route('admin.clientes.index'))
            ->assertRedirect(route('login'));
    }
}

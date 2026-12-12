<?php

namespace Tests\Feature;

use App\Models\Ajuste;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     */
    public function test_the_application_redirects_to_login(): void
    {
        $response = $this->get('/');

        $response->assertRedirect(route('login'));
    }

    public function test_the_settings_form_displays_saved_company_data(): void
    {
        $user = User::factory()->create();

        Ajuste::create([
            'nombre' => 'Farmacia del Sur',
            'descripcion' => 'Atención y salud',
            'direccion' => 'Av. Principal 123',
            'telefono' => '987654321',
            'email' => 'ventas@farmaciasur.test',
            'divisa' => 'PEN',
            'web' => 'https://farmaciasur.test',
        ]);

        $this->actingAs($user)
            ->get('/admin/ajustes')
            ->assertOk()
            ->assertSee('Farmacia del Sur')
            ->assertSee('Atención y salud')
            ->assertSee('https://farmaciasur.test');
    }

    public function test_logout_redirects_to_login(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/logout')
            ->assertRedirect(route('login'));
    }

    public function test_fixed_admin_credentials_can_log_in(): void
    {
        User::factory()->create([
            'email' => 'admin@admin.com',
            'password' => Hash::make('12345678'),
        ]);

        $this->post('/login', [
            'email' => 'admin@admin.com',
            'password' => '12345678',
        ])
            ->assertRedirect('/home')
            ->assertSessionHasNoErrors();

        $this->assertAuthenticated();
    }

    public function test_seller_cannot_open_administration_routes(): void
    {
        $seller = User::factory()->create();
        $seller->syncRoles([Role::findOrCreate('VENDEDOR', 'web')]);

        $this->actingAs($seller)
            ->get(route('admin.usuarios.index'))
            ->assertForbidden();

        $this->actingAs($seller)
            ->get(route('admin.ventas.index'))
            ->assertOk();
    }
}

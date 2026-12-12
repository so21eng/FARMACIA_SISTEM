<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class RoleManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_role_names_are_unique_even_with_different_case_or_surrounding_spaces(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('admin.roles.store'), ['name' => 'Administrador'])
            ->assertRedirect(route('admin.roles.index'));

        $this->actingAs($user)
            ->post(route('admin.roles.store'), ['name' => ' administrador '])
            ->assertSessionHasErrors([
                'name' => 'Este rol ya está registrado.',
            ]);

        $this->assertSame(
            1,
            Role::query()->where('guard_name', 'web')->count()
        );
    }

    public function test_roles_list_shows_two_records_per_page_and_record_range(): void
    {
        $user = User::factory()->create();

        foreach (range(1, 4) as $number) {
            Role::create([
                'name' => 'Role ' . $number,
                'guard_name' => 'web',
            ]);
        }

        $this->actingAs($user)
            ->get(route('admin.roles.index', ['page' => 2]))
            ->assertOk()
            ->assertSee('Mostrando 3 a 4 de 4 registros')
            ->assertSee('Role 3')
            ->assertSee('Role 4')
            ->assertDontSee('Role 2')
            ->assertDontSee('Previous')
            ->assertDontSee('Next')
            ->assertDontSee('Showing');
    }

    public function test_role_seeder_creates_twenty_roles_and_can_be_repeated(): void
    {
        $this->seed(RoleSeeder::class);
        $this->seed(RoleSeeder::class);

        $this->assertSame(
            20,
            Role::query()->where('name', 'like', 'Rol de prueba %')->count()
        );
    }

    public function test_roles_can_be_searched_by_name_and_search_is_kept_in_pagination_links(): void
    {
        $user = User::factory()->create();

        foreach (range(1, 11) as $number) {
            Role::create([
                'name' => sprintf('Vendedor %02d', $number),
                'guard_name' => 'web',
            ]);
        }

        Role::create([
            'name' => 'Administrador',
            'guard_name' => 'web',
        ]);

        $this->actingAs($user)
            ->get(route('admin.roles.index', ['search' => 'vendedor']))
            ->assertOk()
            ->assertSee('Mostrando 1 a 10 de 11 registros')
            ->assertSee('11 resultados encontrados')
            ->assertSee('Vendedor 01')
            ->assertDontSee('Administrador')
            ->assertSee('search=vendedor', false);
    }

    public function test_role_search_ignores_spaces_and_letter_case(): void
    {
        $user = User::factory()->create();

        Role::create([
            'name' => 'FEZ231',
            'guard_name' => 'web',
        ]);

        $this->actingAs($user)
            ->get(route('admin.roles.index', ['search' => 'fez 231']))
            ->assertOk()
            ->assertSee('FEZ231')
            ->assertSee('1 resultado encontrado')
            ->assertSee('Mostrando 1 a 1 de 1 registros');
    }
}

<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_be_created_with_a_unique_email_and_hashed_password(): void
    {
        $admin = User::factory()->create();
        $role = Role::create(['name' => 'Vendedor', 'guard_name' => 'web']);

        $this->actingAs($admin)
            ->post(route('admin.usuarios.store'), [
                'name' => 'Usuario de prueba',
                'email' => 'usuario@example.test',
                'role_id' => $role->id,
                'password' => 'password-123',
                'password_confirmation' => 'password-123',
            ])
            ->assertRedirect(route('admin.usuarios.index'));

        $user = User::query()->where('email', 'usuario@example.test')->firstOrFail();
        $this->assertSame('Usuario de prueba', $user->name);
        $this->assertTrue(Hash::check('password-123', $user->password));
        $this->assertTrue($user->hasRole('Vendedor'));
    }

    public function test_duplicate_user_emails_are_rejected_without_case_sensitivity(): void
    {
        $admin = User::factory()->create();
        User::factory()->create(['email' => 'existing@example.test']);

        $this->actingAs($admin)
            ->post(route('admin.usuarios.store'), [
                'name' => 'Otro usuario',
                'email' => 'EXISTING@example.test',
                'password' => 'password-123',
                'password_confirmation' => 'password-123',
            ])
            ->assertSessionHasErrorsIn('createUser', [
                'email' => 'Este correo ya está registrado.',
            ]);
    }

    public function test_users_can_be_searched_by_name_or_email(): void
    {
        $admin = User::factory()->create();
        User::factory()->create([
            'name' => 'María Flores',
            'email' => 'maria@example.test',
        ]);
        User::factory()->create([
            'name' => 'Pedro Pérez',
            'email' => 'pedro@example.test',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.usuarios.index', ['search' => 'MARIA']))
            ->assertOk()
            ->assertSee('María Flores')
            ->assertDontSee('Pedro Pérez')
            ->assertSee('1 resultado encontrado');

        $this->actingAs($admin)
            ->get(route('admin.usuarios.index', ['search' => 'pedro@example']))
            ->assertOk()
            ->assertSee('Pedro Pérez')
            ->assertDontSee('María Flores');
    }
}

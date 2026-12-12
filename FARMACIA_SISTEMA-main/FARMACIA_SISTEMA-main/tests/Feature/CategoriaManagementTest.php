<?php

namespace Tests\Feature;

use App\Models\Categoria;
use App\Models\User;
use Database\Seeders\CategoriaSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoriaManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_category_seeder_creates_ten_records_without_duplicates(): void
    {
        $this->seed(CategoriaSeeder::class);
        $this->seed(CategoriaSeeder::class);

        $this->assertSame(10, Categoria::query()->count());
    }

    public function test_category_can_be_created_and_duplicate_names_are_rejected(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('admin.categorias.store'), ['nombre' => 'Medicamentos'])
            ->assertRedirect(route('admin.categorias.index'));

        $this->assertDatabaseHas('categorias', ['nombre' => 'Medicamentos']);

        $this->actingAs($user)
            ->post(route('admin.categorias.store'), ['nombre' => '  medicamentos  '])
            ->assertSessionHasErrorsIn('createCategoria', 'nombre');

        $this->assertSame(1, Categoria::query()->count());
    }

    public function test_categories_can_be_searched_by_name(): void
    {
        $user = User::factory()->create();
        Categoria::create(['nombre' => 'Cuidado personal']);
        Categoria::create(['nombre' => 'Vitaminas']);

        $this->actingAs($user)
            ->get(route('admin.categorias.index', ['search' => 'CUIDADO']))
            ->assertOk()
            ->assertSee('Cuidado personal')
            ->assertDontSee('Vitaminas')
            ->assertSee('1 resultado encontrado');
    }

    public function test_category_can_be_updated_and_deleted(): void
    {
        $user = User::factory()->create();
        $categoria = Categoria::create(['nombre' => 'Categoria anterior']);

        $this->actingAs($user)
            ->put(route('admin.categorias.update', $categoria), ['nombre' => 'Categoria actualizada'])
            ->assertRedirect(route('admin.categorias.index'));

        $this->assertDatabaseHas('categorias', [
            'id' => $categoria->id,
            'nombre' => 'Categoria actualizada',
        ]);

        $this->actingAs($user)
            ->delete(route('admin.categorias.destroy', $categoria))
            ->assertRedirect(route('admin.categorias.index'));

        $this->assertDatabaseMissing('categorias', ['id' => $categoria->id]);
    }
}

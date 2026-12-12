<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
   public function run(): void
{
    // 1. Primero roles y usuario admin
    $this->call(RoleSeeder::class);

    User::updateOrCreate(
        ['email' => 'admin@admin.com'],
        ['name' => 'KHAREN AMELI', 'password' => Hash::make('12345678')]
    )->assignRole('SUPER ADMIN');

    // 2. Tablas independientes o padres
    $this->call(SucursalSeeder::class);
    $this->call(UbicacionFisicaSeeder::class);
    $this->call(CategoriaSeeder::class);
    $this->call(LaboratorioSeeder::class); // <-- Añadir este seeder aquí
    $this->call(FormaFarmaceuticaSeeder::class);
    $this->call(PresentacionSeeder::class);
    $this->call(ProveedorSeeder::class);
    $this->call(ProductoSeeder::class);
    $this->call(LoteSeeder::class);
    $this->call(CajaSeeder::class);

    // 3. Tablas dependientes
    $this->call(EmpleadoSeeder::class);
    $this->call(AjusteSeeder::class);
}
};
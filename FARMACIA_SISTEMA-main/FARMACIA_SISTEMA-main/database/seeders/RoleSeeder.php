<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (['SUPER ADMIN', 'ADMINISTRADOR', 'VENDEDOR'] as $name) {
            Role::findOrCreate($name, 'web');
        }

        Role::query()
            ->where('guard_name', 'web')
            ->whereNotIn('name', ['SUPER ADMIN', 'ADMINISTRADOR', 'VENDEDOR'])
            ->delete();
    }
}
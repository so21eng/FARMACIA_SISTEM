<?php

namespace Tests;

use App\Models\User;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Spatie\Permission\Models\Role;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $adminRole = Role::findOrCreate('SUPER ADMIN', 'web');

        User::created(function (User $user) use ($adminRole) {
            $user->assignRole($adminRole);
        });
    }
}

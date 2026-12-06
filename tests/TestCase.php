<?php

namespace Tests;

use App\Models\User;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

abstract class TestCase extends BaseTestCase
{
    //
    protected function setUp(): void
{
    parent::setUp();

    $this->seed([
        \Database\Seeders\RoleSeeder::class,
        \Database\Seeders\PermissionSeeder::class,
        \Database\Seeders\RolePermissionSeeder::class,
    ]);

}
    protected function connecterAdmin()
{
    app()[PermissionRegistrar::class]->forgetCachedPermissions();

    $admin = User::factory()->create([
        'name' => 'Admin Test',
        'email' => fake()->unique()->safeEmail(),
        'password' => bcrypt('password'),
    ]);

    $role = Role::where('name', 'admin')
        ->where('guard_name', 'web')
        ->first();

    $admin->assignRole($role);

    // Important : recharge les permissions après assignation
    $admin->load('roles.permissions');

    app()[PermissionRegistrar::class]->forgetCachedPermissions();

    $this->actingAs($admin);

    return $admin;
}

}
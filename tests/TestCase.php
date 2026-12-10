<?php

namespace Tests;

use App\Enums\PortalRole;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

abstract class TestCase extends BaseTestCase
{
    protected function role(PortalRole $role): Role
    {
        $permissions = $role->permissions();
        app(PermissionRegistrar::class)->forgetCachedPermissions();
        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission, 'web');
        }
        app(PermissionRegistrar::class)->forgetCachedPermissions();
        $role = Role::findOrCreate($role, 'web');
        $role->syncPermissions($permissions);

        return $role;
    }
}

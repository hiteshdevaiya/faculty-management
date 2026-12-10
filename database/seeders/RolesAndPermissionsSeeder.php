<?php

namespace Database\Seeders;

use App\Enums\PortalPermission;
use App\Enums\PortalRole;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        $registrar = app(PermissionRegistrar::class);
        $registrar->forgetCachedPermissions();

        foreach (PortalPermission::cases() as $permission) {
            Permission::findOrCreate($permission, 'web');
        }

        $registrar->forgetCachedPermissions();

        foreach (PortalRole::cases() as $role) {
            Role::findOrCreate($role, 'web')->syncPermissions($role->permissions());
        }
    }
}

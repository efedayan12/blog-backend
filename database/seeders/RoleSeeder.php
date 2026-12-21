<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        Role::findOrCreate('super_admin');

        Role::findOrCreate('editor')->syncPermissions(
            $this->permissions(['Category', 'Post', 'Comment'], ['ViewAny', 'View', 'Create', 'Update', 'Delete', 'DeleteAny'])
        );

        Role::findOrCreate('moderator')->syncPermissions(
            $this->permissions(['Comment'], ['ViewAny', 'View', 'Update', 'Delete', 'DeleteAny'])
        );
    }

    private function permissions(array $models, array $actions): array
    {
        $names = [];

        foreach ($models as $model) {
            foreach ($actions as $action) {
                $names[] = Permission::findOrCreate("{$action}:{$model}")->name;
            }
        }

        return $names;
    }
}

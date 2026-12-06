<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $entities = [
            'note',
            'étudiant',
            'inscription',
            'formation',
            'ue',
            'ecue',
            'ue_ecue',
        ];

        foreach ($entities as $entity) {

            Permission::firstOrCreate([
                'name' => "view $entity",
                'guard_name' => 'web',
            ]);

            Permission::firstOrCreate([
                'name' => "create $entity",
                'guard_name' => 'web',
            ]);

            Permission::firstOrCreate([
                'name' => "edit $entity",
                'guard_name' => 'web',
            ]);

            Permission::firstOrCreate([
                'name' => "delete $entity",
                'guard_name' => 'web',
            ]);
        }
    }
}
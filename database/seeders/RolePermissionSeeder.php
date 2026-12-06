<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // récupérer rôles
        $admin = Role::where('name','admin')->first();
        $user  = Role::where('name','user')->first();

        // permissions
        $note = [
            'create note','edit note','delete note','view note'
        ];

        $etudiant = [
            'create étudiant','edit étudiant','delete étudiant', 'view étudiant'
        ];

        $inscription = [
            'create inscription','edit inscription','delete inscription', 'view inscription'
        ];

        $formation = [
            'create formation','edit formation','delete formation', 'view formation'
        ];

        $ue = [
            'create ue','edit ue','delete ue', 'view ue'
        ];

        $ecue = [
            'create ecue','edit ecue','delete ecue', 'view ecue'
        ];

        $ue_ecue = [
            'create ue_ecue','edit ue_ecue','delete ue_ecue', 'view ue_ecue'

        ];

        // ADMIN -> toutes permissions
        $admin->syncPermissions(Permission::all());

        // USER -> permissions limitées
        $user->syncPermissions(['view étudiant','view formation','view inscription','view ue','view ecue','view ue_ecue',
            'create formation','edit formation','delete formation','create ue','edit ue','delete ue',
            'create ecue','edit ecue','delete ecue','create ue_ecue','edit ue_ecue','delete ue_ecue', 'view note'

        ]);
    }
}

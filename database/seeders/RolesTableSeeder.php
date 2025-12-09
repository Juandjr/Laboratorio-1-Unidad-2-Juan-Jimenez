<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RolesTableSeeder extends Seeder
{
    public function run()
    {
        $roles = [
            ['name' => 'lector', 'description' => 'Puede leer publicaciones y comentar'],
            ['name' => 'editor', 'description' => 'Puede crear y editar sus publicaciones'],
            ['name' => 'admin', 'description' => 'Acceso total al sistema'],
        ];

        foreach ($roles as $role) {
            DB::table('roles')->updateOrInsert(['name' => $role['name']], $role);
        }
    }
}

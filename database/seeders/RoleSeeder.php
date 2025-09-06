<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use App\Models\User;        // modèle User
use App\Models\Medecin;     // modèle Medecin
use App\Models\Specialite; 


class RoleSeeder extends Seeder {
    public function run(): void {
        foreach (['admin','medecin','patient'] as $r) {
            Role::firstOrCreate(['name'=>$r]);
        }
    }
}

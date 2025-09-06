<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Specialite;
use App\Models\User;        // modèle User
use App\Models\Medecin;     // modèle Medecin


class SpecialiteSeeder extends Seeder {
    public function run(): void {
        foreach (['Cardiologie','Pédiatrie','Dermatologie','Gynécologie','ORL'] as $s) {
            Specialite::firstOrCreate(['nom'=>$s]);
        }
    }
}

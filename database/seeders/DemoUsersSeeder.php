<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Patient;
use App\Models\Medecin;     // modèle Medecin
use App\Models\Specialite; 

class DemoUsersSeeder extends Seeder {
    public function run(): void {
        // Admin
        $admin = User::firstOrCreate(
            ['email'=>'admin@demo.com'],
            ['name'=>'Admin', 'password'=>bcrypt('password')]
        );
        $admin->assignRole('admin');

        // Médecin
        $uMed = User::firstOrCreate(
            ['email'=>'doc@demo.com'],
            ['name'=>'Dr Demo', 'password'=>bcrypt('password')]
        );
        $uMed->assignRole('medecin');
        $med = Medecin::firstOrCreate([
            'user_id'=>$uMed->id,
            'specialite_id'=>Specialite::where('nom','Cardiologie')->first()->id,
            'ville'=>'Dakar',
        ]);

        // Patient
        $uPat = User::firstOrCreate(
            ['email'=>'patient@demo.com'],
            ['name'=>'Patient Demo', 'password'=>bcrypt('password')]
        );
        $uPat->assignRole('patient');
        Patient::firstOrCreate(['user_id'=>$uPat->id]);
    }
}

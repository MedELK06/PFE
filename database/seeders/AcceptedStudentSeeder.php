<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class AcceptedStudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $students = [
            ['cne' => 'D134567890', 'nom' => 'EL KASSIMI', 'prenom' => 'Mohamed'],
            ['cne' => 'G134567891', 'nom' => 'BENANI', 'prenom' => 'Karima'],
            ['cne' => 'H134567892', 'nom' => 'TOUATI', 'prenom' => 'Amine'],
            ['cne' => 'J134567893', 'nom' => 'SADIKI', 'prenom' => 'Fatima'],
            ['cne' => 'K134567894', 'nom' => 'MANSOURI', 'prenom' => 'Youssef'],
        ];

        foreach ($students as $student) {
            \App\Models\AcceptedStudent::updateOrCreate(
                ['cne' => $student['cne']],
                ['nom' => $student['nom'], 'prenom' => $student['prenom']]
            );
        }
    }
}

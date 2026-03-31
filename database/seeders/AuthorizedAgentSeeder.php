<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AuthorizedAgentSeeder extends Seeder
{
    public function run()
    {
        DB::table('authorized_agents')->insert([
            [
                'code' => 'AGENT001',
                'nom' => 'ALAMI',
                'prenom' => 'Ahmed',
                'email' => 'a.alami@univ.ma',
                'cin' => 'AB123456',
                'email_academique' => 'a.alami@academique.ma'
            ],
            [
                'code' => 'AGENT002',
                'nom' => 'BENNANI',
                'prenom' => 'Sara',
                'email' => 's.bennani@univ.ma',
                'cin' => 'CD789012',
                'email_academique' => 's.bennani@academique.ma'
            ],
            [
                'code' => 'AGENT003',
                'nom' => 'CHAKIR',
                'prenom' => 'Youssef',
                'email' => 'y.chakir@univ.ma',
                'cin' => 'EF345678',
                'email_academique' => 'y.chakir@academique.ma'
            ],
        ]);
    }
}

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class CreateFilieresTable extends Migration
{
    public function up()
    {
        Schema::create('filieres', function (Blueprint $table) {
            $table->id();
            $table->string('nom')->unique();
            $table->timestamps();
        });

        // Insert some default filières automatically
        DB::table('filieres')->insert([
            ['nom' => "Génie Informatique Embarquée", 'created_at' => now(), 'updated_at' => now()],
            ['nom' => "Informatique Décisionnelle et Intelligence Artificielle", 'created_at' => now(), 'updated_at' => now()],
            ['nom' => "Gestion des Réseaux & Sécurité", 'created_at' => now(), 'updated_at' => now()],
            ['nom' => "Système d'Information et Ingénierie de Données", 'created_at' => now(), 'updated_at' => now()],
            ['nom' => "Web Design et Marketing Digital", 'created_at' => now(), 'updated_at' => now()],
            ['nom' => "Technologie Automobile", 'created_at' => now(), 'updated_at' => now()],
            ['nom' => "Génie Electrotechnique et Energies Renouvelables", 'created_at' => now(), 'updated_at' => now()],
            ['nom' => "Génie Electronique, Informatique Industrielle et Robotique", 'created_at' => now(), 'updated_at' => now()],
            ['nom' => "Conception et Prototypage Industriel", 'created_at' => now(), 'updated_at' => now()],
            ['nom' => "Génie Mécatronique", 'created_at' => now(), 'updated_at' => now()],
            ['nom' => "Génie Mécanique et Productique", 'created_at' => now(), 'updated_at' => now()],
            ['nom' => "Génie Civil et Efficacité Energétique", 'created_at' => now(), 'updated_at' => now()],
            ['nom' => "Finance, Comptabilité et Fiscalité", 'created_at' => now(), 'updated_at' => now()],
            ['nom' => "Informatique et Gestion des Entreprises", 'created_at' => now(), 'updated_at' => now()],
            ['nom' => "Management Logistique et Nouvelles Technologies", 'created_at' => now(), 'updated_at' => now()],
            ['nom' => "Marketing et E-Commerce", 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    public function down()
    {
        Schema::dropIfExists('filieres');
    }
}

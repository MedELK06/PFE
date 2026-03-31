<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUtilisateurTable extends Migration
{
    public function up()
    {
        Schema::create('utilisateur', function (Blueprint $table) {
            $table->id('id_utilisateur');
            $table->string('nom_util', 100);
            $table->string('prenom_util', 100);
            $table->string('email_util', 150)->unique();
            $table->text('password');
            $table->enum('role', ['etudiant', 'agent', 'admin'])->default('etudiant');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('utilisateur');
    }
}

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPreInscriptionColumnsToEtudiant extends Migration
{
    public function up()
    {
        Schema::table('etudiant', function (Blueprint $table) {
            $table->unsignedBigInteger('filiere_id')->nullable()->after('telephone');
            $table->enum('dossier_statut', ['en cours', 'a couriger', 'accepter', 'refuser'])->nullable()->after('filiere_id');
            
            $table->foreign('filiere_id')->references('id')->on('filieres')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::table('etudiant', function (Blueprint $table) {
            $table->dropForeign(['filiere_id']);
            $table->dropColumn(['filiere_id', 'dossier_statut']);
        });
    }
}

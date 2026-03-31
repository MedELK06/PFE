<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEtudiantTable extends Migration
{
    public function up()
    {
        Schema::create('etudiant', function (Blueprint $table) {
            $table->unsignedBigInteger('id_utilisateur')->primary();
            $table->date('naissance')->nullable();
            $table->string('telephone', 20)->nullable();
            $table->string('cne', 20)->nullable(); // Code Massar / CNE
            $table->timestamps();

            $table->foreign('id_utilisateur')
                  ->references('id_utilisateur')
                  ->on('utilisateur')
                  ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('etudiant');
    }
	/**
	 */
	function __construct() {
	}
}

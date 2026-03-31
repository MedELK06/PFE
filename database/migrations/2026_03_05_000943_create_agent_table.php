<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAgentTable extends Migration
{
    public function up()
    {
        Schema::create('agent', function (Blueprint $table) {
            $table->unsignedBigInteger('id_utilisateur')->primary();
            $table->string('code', 50)->nullable(); // Code Agent (Identifiant)
            $table->timestamps();

            $table->foreign('id_utilisateur')
                  ->references('id_utilisateur')
                  ->on('utilisateur')
                  ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('agent');
    }
}

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCinToEtudiantTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('etudiant', function (Blueprint $table) {
            $table->string('cin', 15)->unique()->nullable()->after('id_utilisateur');
        });
    }

    public function down()
    {
        Schema::table('etudiant', function (Blueprint $table) {
            $table->dropColumn('cin');
        });
    }
}

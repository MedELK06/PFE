<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeAgeToNaissanceInAgentTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('agent', function (Blueprint $blueprint) {
            $blueprint->dropColumn('age');
            $blueprint->date('naissance')->nullable()->after('prenom');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('agent', function (Blueprint $blueprint) {
            $blueprint->dropColumn('naissance');
            $blueprint->integer('age')->nullable()->after('prenom');
        });
    }
}

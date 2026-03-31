<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCinToAgentTable extends Migration
{
   
    public function up()
    {
        Schema::table('agent', function (Blueprint $table) {
            $table->string('cin', 15)->unique()->nullable()->after('id_utilisateur');
        });
    }

    public function down()
    {
        Schema::table('agent', function (Blueprint $table) {
            $table->dropColumn('cin');
        });
    }
}

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('agent', function (Blueprint $table) {
            if (!Schema::hasColumn('agent', 'nom')) {
                $table->string('nom')->nullable()->after('code');
            }
            if (!Schema::hasColumn('agent', 'prenom')) {
                $table->string('prenom')->nullable()->after('nom');
            }
            if (!Schema::hasColumn('agent', 'age')) {
                $table->integer('age')->nullable()->after('prenom');
            }
            if (!Schema::hasColumn('agent', 'telephone')) {
                $table->string('telephone')->nullable()->after('age');
            }
        });

        Schema::table('authorized_agents', function (Blueprint $table) {
            if (!Schema::hasColumn('authorized_agents', 'prenom')) {
                $table->string('prenom')->nullable()->after('nom');
            }
            if (!Schema::hasColumn('authorized_agents', 'cin')) {
                $table->string('cin')->nullable()->after('prenom');
            }
            if (!Schema::hasColumn('authorized_agents', 'age')) {
                $table->integer('age')->nullable()->after('cin');
            }
            if (!Schema::hasColumn('authorized_agents', 'telephone')) {
                $table->string('telephone')->nullable()->after('age');
            }
        });
    }

    public function down()
    {
        Schema::table('agent', function (Blueprint $table) {
            $table->dropColumn(['nom', 'prenom', 'age', 'telephone']);
        });

        Schema::table('authorized_agents', function (Blueprint $table) {
            $table->dropColumn(['prenom', 'cin', 'age', 'telephone']);
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasColumn('agent', 'photo')) {
            Schema::table('agent', function (Blueprint $table) {
                $table->string('photo')->nullable()->after('prenom');
            });
        }
        if (!Schema::hasColumn('authorized_agents', 'photo')) {
            Schema::table('authorized_agents', function (Blueprint $table) {
                $table->string('photo')->nullable()->after('prenom');
            });
        }
    }

    public function down()
    {
        Schema::table('agent', function (Blueprint $table) {
            $table->dropColumn('photo');
        });
        Schema::table('authorized_agents', function (Blueprint $table) {
            $table->dropColumn('photo');
        });
    }
};

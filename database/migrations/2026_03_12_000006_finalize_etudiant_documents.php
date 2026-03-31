<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('etudiant', function (Blueprint $table) {
            if (!Schema::hasColumn('etudiant', 'scan_cin_verso')) {
                $table->string('scan_cin_verso')->nullable()->after('scan_cin');
            }
            if (!Schema::hasColumn('etudiant', 'scan_assurance')) {
                $table->string('scan_assurance')->nullable()->after('releve_notes');
            }
        });
    }

    public function down()
    {
        Schema::table('etudiant', function (Blueprint $table) {
            $table->dropColumn(['scan_cin_verso', 'scan_assurance']);
        });
    }
};

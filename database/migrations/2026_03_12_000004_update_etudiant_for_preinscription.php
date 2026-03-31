<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('etudiant', function (Blueprint $table) {
            if (!Schema::hasColumn('etudiant', 'motif_decision')) {
                $table->text('motif_decision')->nullable()->after('dossier_statut');
            }
            if (!Schema::hasColumn('etudiant', 'photo_personnelle')) {
                $table->string('photo_personnelle')->nullable()->after('motif_decision');
            }
            if (!Schema::hasColumn('etudiant', 'scan_bac')) {
                $table->string('scan_bac')->nullable()->after('photo_personnelle');
            }
            if (!Schema::hasColumn('etudiant', 'scan_cin')) {
                $table->string('scan_cin')->nullable()->after('scan_bac');
            }
            if (!Schema::hasColumn('etudiant', 'releve_notes')) {
                $table->string('releve_notes')->nullable()->after('scan_cin');
            }
        });
    }

    public function down()
    {
        Schema::table('etudiant', function (Blueprint $table) {
            $table->dropColumn(['motif_decision', 'photo_personnelle', 'scan_bac', 'scan_cin', 'releve_notes']);
        });
    }
};

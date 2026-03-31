<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddOriginalFilenameToEtudiant extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('etudiant', function (Blueprint $table) {
            $table->string('orig_photo_personnelle')->nullable();
            $table->string('orig_scan_bac')->nullable();
            $table->string('orig_scan_cin')->nullable();
            $table->string('orig_scan_cin_verso')->nullable();
            $table->string('orig_releve_notes')->nullable();
            $table->string('orig_scan_assurance')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('etudiant', function (Blueprint $table) {
            $table->dropColumn(['orig_photo_personnelle', 'orig_scan_bac', 'orig_scan_cin', 'orig_scan_cin_verso', 'orig_releve_notes', 'orig_scan_assurance']);
        });
    }
}

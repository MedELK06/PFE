<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFiliereToAcceptedStudents extends Migration
{
    public function up()
    {
        Schema::table('accepted_students', function (Blueprint $table) {
            $table->unsignedBigInteger('filiere_id')->nullable()->after('prenom');
            $table->date('date_naissance')->nullable()->after('filiere_id');
            
            $table->foreign('filiere_id')->references('id')->on('filieres')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::table('accepted_students', function (Blueprint $table) {
            $table->dropForeign(['filiere_id']);
            $table->dropColumn(['filiere_id', 'date_naissance']);
        });
    }
}

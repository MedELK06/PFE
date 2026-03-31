<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAuthorizedAgentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('authorized_agents', function (Blueprint $table) {
            $table->id();
            $table->string('code', 50)->unique(); // Secret code provided by the university
            $table->string('email')->unique()->nullable();
            $table->string('nom')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('authorized_agents');
    }
}

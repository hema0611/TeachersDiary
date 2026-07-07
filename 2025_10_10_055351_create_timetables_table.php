<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */

    public function up()
    {
    Schema::create('timetables', function (Blueprint $table) {
        $table->id();
        $table->unsignedInteger('period_number');
        $table->string('time', 50); 
        $table->string('mon', 100)->nullable();
        $table->string('tue', 100)->nullable();
        $table->string('wed', 100)->nullable();
        $table->string('thu', 100)->nullable();
        $table->string('fri', 100)->nullable();
        $table->string('sat', 100)->nullable();
        $table->foreignId('teacher_id')->constrained();
        $table->timestamps();

});

}

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('timetables');
    }
};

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
    Schema::create('workloads', function (Blueprint $table) {
    $table->id();
    $table->string('class');
    $table->string('semester');
    $table->string('subject_title');
    $table->integer('num_periods');
    $table->foreignId('teacher_id')
      ->constrained('teachers')
      ->onDelete('cascade');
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
        Schema::dropIfExists('workloads');
    }
};

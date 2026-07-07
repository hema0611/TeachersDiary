<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('daily_diaries', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('teacher_id'); // Foreign key to teachers table
            $table->integer('periodnumber')->nullable();
            $table->string('time')->nullable();
            $table->string('class')->nullable();
            $table->string('topicstought')->nullable();
            $table->text('other_activities')->nullable(); // Newly added field
            $table->timestamps();

            // Optional: If you want to enforce foreign key constraint
            $table->foreign('teacher_id')->references('id')->on('teachers')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('daily_diaries');
    }
};

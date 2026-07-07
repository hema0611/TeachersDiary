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
    Schema::create('syllabus_completions', function (Blueprint $table) {
        $table->id(); // Sr. No.
        $table->unsignedBigInteger('teacher_id'); // connect to teachers table
        $table->string('class');
        $table->integer('lectures_allocated');
        $table->integer('lectures_taken');
        $table->decimal('percentage', 5, 2)->nullable();
        $table->text('reason')->nullable();
        $table->timestamps();

        // Foreign key relation
        $table->foreign('teacher_id')->references('id')->on('teachers')->onDelete('cascade');
    });
}


    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('syllabus_completions');
    }
};

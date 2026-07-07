<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('personal_memos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('teacher_id');
            $table->string('profile_picture')->nullable();
            $table->string('qualification')->nullable();
            $table->string('designation')->nullable();
            $table->string('department')->nullable();
            $table->string('mobile')->nullable();
            $table->string('aadhar')->nullable();
            $table->string('blood_group')->nullable();
            $table->date('dob')->nullable();
            $table->date('date_of_appointment')->nullable();
            $table->string('approval_number')->nullable();
            $table->string('pay_scale')->nullable();
            $table->string('grade_pay')->nullable();
            $table->text('address')->nullable();
            $table->timestamps();

            $table->foreign('teacher_id')
                  ->references('id')
                  ->on('teachers')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('personal_memos');
    }
};

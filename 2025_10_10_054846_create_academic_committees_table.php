<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('academic_committees', function (Blueprint $table) {
            $table->id(); 
            $table->integer('series_number')->nullable(); 
            $table->string('committee_name'); 
            $table->string('designation');   
            $table->foreignId('teacher_id')->constrained()->onDelete('cascade'); 
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('academic_committees');
    }
};

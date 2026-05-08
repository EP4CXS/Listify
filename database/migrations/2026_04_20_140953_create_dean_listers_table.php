<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('dean_listers', function (Blueprint $table) {
            $table->id();
            $table->string('student_name');
            $table->string('student_number')->index();
            $table->string('email')->nullable();
            $table->foreignId('department_id');
            $table->string('course');
            $table->string('year_level');
            $table->string('semester');
            $table->string('school_year');
            $table->decimal('gpa', 4, 2)->nullable();
            $table->string('remarks')->nullable();
            $table->string('image_path')->nullable();
            $table->string('status')->default('draft')->index();
            $table->timestamp('published_at')->nullable();
            $table->foreignId('created_by')->nullable();
            $table->foreignId('updated_by')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dean_listers');
    }
};

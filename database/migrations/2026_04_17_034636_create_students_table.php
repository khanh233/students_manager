<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('students', function (Blueprint $table) {
            $table->id(); // [cite: 8]
            $table->string('student_name'); // [cite: 9]
            // Khai báo FK và cascade khi xóa [cite: 10, 38, 43]
            $table->foreignId('class_id')->constrained('classrooms')->cascadeOnDelete(); 
            $table->timestamps();
        });
    }
    public function down() { Schema::dropIfExists('students'); }
};
<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('student_subject', function (Blueprint $table) {
            // [cite: 15, 16, 17, 45]
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->foreignId('subject_id')->constrained()->cascadeOnDelete();
            $table->float('score')->nullable(); // [cite: 18]
            $table->timestamp('registered_at')->useCurrent(); // [cite: 19]
        });
    }
    public function down() { Schema::dropIfExists('student_subject'); }
};
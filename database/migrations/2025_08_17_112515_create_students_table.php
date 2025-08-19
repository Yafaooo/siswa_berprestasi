<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('nis')->unique();
            $table->string('nama');
            $table->string('kelas')->nullable();
            // Nilai 0-100
            $table->unsignedTinyInteger('disiplin');   // 0..100
            $table->unsignedTinyInteger('sikap');      // 0..100
            $table->unsignedTinyInteger('nilai_rapor');// 0..100
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('students');
    }
};

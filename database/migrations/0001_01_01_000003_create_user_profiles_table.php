<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('user_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            // Profil User
            $table->date('birth_date')->nullable();                  // Tanggal Lahir
            $table->enum('gender', ['L', 'P'])->nullable();          // Jenis Kelamin (L/P)
            $table->string('institution')->nullable();               // Asal Instansi Pendidikan
            $table->string('whatsapp', 30)->nullable();              // Nomor WA

            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('user_profiles');
    }
};

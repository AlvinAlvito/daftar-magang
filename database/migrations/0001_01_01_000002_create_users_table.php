<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            // Auth dasar
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');

            // Role (saat ini hanya 'user'; admin manual via session)
            $table->enum('role', ['user'])->default('user');

            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('users');
    }
};

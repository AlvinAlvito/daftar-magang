<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('internship_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            // Formulir pendaftaran magang
            $table->string('applicant_name');                        // Nama pendaftar (snapshot saat apply)
            $table->string('school_origin');                         // Asal sekolah/kampus
            $table->string('letter_path');                           // Dokumen surat magang (path file)
            $table->date('start_date');
            $table->date('end_date');

            // Status seleksi untuk dashboard admin (terima/tolak/hapus)
            $table->enum('status', ['pending', 'accepted', 'rejected'])->default('pending');

            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('internship_applications');
    }
};

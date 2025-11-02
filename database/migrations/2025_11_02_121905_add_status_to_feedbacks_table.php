<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('feedbacks', function (Blueprint $table) {
            // Tambah status; default pending
            $table->enum('status', ['pending','approved','rejected'])->default('pending')->after('content');

            // (Opsional) kalau sebelumnya ada is_approved default true, ubah jadi nullable untuk kompatibilitas
            if (Schema::hasColumn('feedbacks', 'is_approved')) {
                $table->boolean('is_approved')->nullable()->default(null)->change();
            }
        });
    }

    public function down(): void {
        Schema::table('feedbacks', function (Blueprint $table) {
            $table->dropColumn('status');
            // kembalikan is_approved kalau perlu (abaikan kalau tidak ingin)
        });
    }
};

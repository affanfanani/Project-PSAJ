<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengajuan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            // fields used by the form
            $table->string('nama');
            $table->string('nisn')->nullable();
            $table->string('kelas')->nullable();
            $table->string('jenis_surat')->nullable();
            $table->text('alasan')->nullable();
            $table->string('catatan_admin')->nullable();

            // status values - include 'diproses' to match controller
            $table->enum('status', ['pending', 'diproses', 'disetujui', 'ditolak'])->default('pending');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengajuan');
    }
};

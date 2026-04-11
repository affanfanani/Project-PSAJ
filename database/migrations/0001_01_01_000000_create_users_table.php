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
    Schema::create('users', function (Blueprint $table) {
    $table->id();
    $table->string('nama'); // ganti dari name
    $table->string('email')->unique();
    $table->string('password');

    // TAMBAHAN PENTING
    $table->enum('role', ['admin', 'user'])->default('user');
    $table->enum('status', ['Aktif', 'Tidak Aktif'])->default('Tidak Aktif');
    $table->string('file_permohonan');
    $table->boolean('is_verified')->default(false);

    $table->rememberToken();
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};

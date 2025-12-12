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
        Schema::create('residents', function (Blueprint $table) {
            $table->id();
            $table->string('nip', 18);
            $table->string('nama', 100);
            $table->string('jabatan', 100)->nullable();
            $table->string('unit_kerja', 150)->nullable();
            $table->string('nomor_skpp', 50)->nullable();
            $table->date('tanggal_terbit');
            $table->string('kategori', 50)->nullable();
            $table->enum('status', ['aktif', 'pindah', 'meninggal_dunia'])->default('aktif');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('residents');
    }
};

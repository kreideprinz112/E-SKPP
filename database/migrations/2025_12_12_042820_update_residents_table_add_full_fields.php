<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('residents', function (Blueprint $table) {
            if (!Schema::hasColumn('residents', 'nip')) {
                $table->string('nip')->nullable();
            }
            if (!Schema::hasColumn('residents', 'nama')) {
                $table->string('nama')->nullable();
            }
            if (!Schema::hasColumn('residents', 'pangkat')) {
                $table->string('pangkat')->nullable();
            }
            if (!Schema::hasColumn('residents', 'jabatan')) {
                $table->string('jabatan')->nullable();
            }
            if (!Schema::hasColumn('residents', 'unit_kerja')) {
                $table->string('unit_kerja')->nullable();
            }
            if (!Schema::hasColumn('residents', 'nomor_skpp')) {
                $table->string('nomor_skpp')->nullable();
            }
            if (!Schema::hasColumn('residents', 'tanggal_terbit')) {
                $table->date('tanggal_terbit')->nullable();
            }
            if (!Schema::hasColumn('residents', 'kategori')) {
                $table->string('kategori')->nullable();
            }
            if (!Schema::hasColumn('residents', 'status')) {
                $table->string('status')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('residents', function (Blueprint $table) {
            $table->dropColumn([
                'nip',
                'nama',
                'pangkat',
                'jabatan',
                'unit_kerja',
                'nomor_skpp',
                'tanggal_terbit',
                'kategori',
                'status',
            ]);
        });
    }
};

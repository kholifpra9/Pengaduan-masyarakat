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
        Schema::create('pengaduans', function (Blueprint $table) {
            $table->id();
            $table->string('judul_aduan', 200);
            $table->string('nama_pelapor', 150);
            $table->string('no_telp_pelapor', 30);
            $table->string('lokasi_kejadian', 255);
            $table->date('tanggal_kejadian');
            $table->text('isi_aduan');
            $table->string('bukti_aduan', 255)->nullable();
            $table->enum('status', ['belum ditinjau', 'ditinjau', 'selesai'])->default('belum ditinjau');
            $table->foreignId('user_id')
                  ->constrained('users');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengaduans');
    }
};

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
        Schema::create('detail_pengaduans', function (Blueprint $table) {
            $table->id();
            $table->date('tgl_ditinjau')->nullable();
            $table->date('tgl_selesai')->nullable();
            $table->foreignId('pengaduan_id')
                  ->constrained('pengaduans')
                  ->onUpdate('cascade')
                  ->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_pengaduans');
    }
};

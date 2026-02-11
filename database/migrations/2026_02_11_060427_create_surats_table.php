<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('surats', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_surat')->unique();
            $table->foreignId('klasifikasi_id')->constrained()->onDelete('cascade');
            $table->date('tanggal_surat');
            $table->string('perihal');
            $table->string('kepada');
            $table->text('isi_ringkas')->nullable();
            $table->string('tahun', 4);
            $table->integer('counter');
            $table->string('created_by');
            $table->timestamps();

            $table->index(['tahun', 'klasifikasi_id']);
            $table->index('tanggal_surat');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('surats');
    }
};

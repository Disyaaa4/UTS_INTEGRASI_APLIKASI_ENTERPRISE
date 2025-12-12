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
        Schema::create('Books', function (Blueprint $table) {
        $table->id();
        $table->string('Judul');
        $table->string('Pengarang');
        $table->string('Penerbit');
        $table->year('Tahun_terbit');
        $table->integer('Jumlah_halaman');
        $table->string('Kategori');
        $table->string('ISBN')->unique();
        $table->enum('Status', ['tersedia', 'dipinjam'])->default('tersedia');
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('Books');
    }
};

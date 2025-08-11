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
        Schema::create('layanan', function (Blueprint $table) {
            $table->id(); // id auto increment
            $table->uuid('uuid')->unique(); // uuid unik
            $table->string('judul'); // judul artikel
            $table->text('deskripsi'); // isi artikel
            $table->string('gambar')->nullable(); // nama file gambar, nullable jika tidak wajib
            $table->timestamps(); // created_at dan updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('layanan');
    }
};

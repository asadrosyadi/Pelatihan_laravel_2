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
        Schema::create('profil', function (Blueprint $table) {
            $table->id(); // id auto increment
            $table->uuid('uuid')->unique(); // uuid unik
            $table->string('nama_perusahaan'); // judul artikel
            $table->string('deskripsi'); // judul artikel
            $table->string('about_us'); // judul artikel
            $table->string('kontak_wa'); // judul artikel
            $table->string('instagram'); // judul artikel
            $table->string('logo')->nullable(); // nama file gambar, nullable jika tidak wajib
            $table->timestamps(); // created_at dan updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('profil');
    }
};

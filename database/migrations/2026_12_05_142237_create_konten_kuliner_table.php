<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('konten_kuliner', function (Blueprint $table) {
            $table->id('id_konten');

            $table->foreignId('id_pengguna')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('id_kategori')
                ->constrained('kategoris', 'id_kategori')
                ->cascadeOnDelete();

            $table->string('judul');
            $table->text('deskripsi');
            $table->string('media')->nullable();
            $table->dateTime('tanggal_upload')->useCurrent();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('konten_kuliner');
    }
};
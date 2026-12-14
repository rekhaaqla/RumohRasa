<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('likes', function (Blueprint $table) {
            $table->id('id_like');

            $table->foreignId('id_pengguna')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('id_konten')
                ->constrained('konten_kuliner', 'id_konten')
                ->cascadeOnDelete();

            $table->dateTime('tanggal_like')->useCurrent();

            $table->timestamps();

            // Satu pengguna hanya bisa menyukai satu konten sekali.
            $table->unique(['id_pengguna', 'id_konten']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('likes');
    }
};
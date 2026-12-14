<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pesans', function (Blueprint $table) {
            $table->id('id_pesan');

            $table->foreignId('id_pengirim')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('id_penerima')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->text('isi_pesan');
            $table->dateTime('waktu_kirim')->useCurrent();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesans');
    }
};
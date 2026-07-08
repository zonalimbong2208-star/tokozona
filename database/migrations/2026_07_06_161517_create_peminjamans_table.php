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
        Schema::create('peminjamans', function (Blueprint $table) {

            $table->id();

            $table->foreignId('user_id')
                  ->constrained('users')
                  ->onDelete('cascade');

            $table->foreignId('buku_id')
                  ->constrained('bukus')
                  ->onDelete('cascade');

            $table->integer('durasi');

            $table->integer('biaya')->default(0);

            $table->enum('status', [
                'Menunggu Konfirmasi',
                'Sedang Dipinjam',
                'Sudah Dikembalikan'
            ])->default('Menunggu Konfirmasi');

            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('peminjamans');
    }
};
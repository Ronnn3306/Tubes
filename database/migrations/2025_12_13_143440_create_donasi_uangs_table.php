<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('donasi_uangs', function (Blueprint $table) {
            $table->id();
            $table->string('nama_donatur');
            $table->decimal('jumlah', 15, 2);
            $table->string('pesan')->nullable();
            $table->string('metode_pembayaran');
            $table->string('bukti_pembayaran')->nullable(); 
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('donasi_uangs');
    }
};
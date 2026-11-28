<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('foods', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('nama');
            $table->unsignedInteger('harga');
            $table->unsignedSmallInteger('waktu_menit');
            $table->string('jenis')->default('berat');
            $table->string('kategori')->nullable();
            $table->unsignedTinyInteger('tingkat_pedas')->default(0);
            $table->string('lokasi')->nullable();
            $table->string('gambar')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('foods');
    }
};
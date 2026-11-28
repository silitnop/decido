<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('decisions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('food_id')->nullable()->constrained('foods')->nullOnDelete();
            $table->unsignedInteger('budget')->default(0);
            $table->string('pedas')->default('bebas');
            $table->unsignedSmallInteger('waktu')->default(0);
            $table->string('mood');
            $table->unsignedTinyInteger('match_score')->nullable();
            $table->boolean('via_random')->default(false);
            $table->json('hasil')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('decisions');
    }
};
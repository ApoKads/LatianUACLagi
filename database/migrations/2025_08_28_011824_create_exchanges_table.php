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
        Schema::create('exchanges', function (Blueprint $table) {
            $table->id();
            $table->foreignId('buyer_id')->constrained('users','id')->cascadeOnDelete();
            $table->foreignId('seller_id')->constrained('users','id')->cascadeOnDelete();
            $table->foreignId('skill_id')->constrained('skills','id')->cascadeOnDelete();
            $table->integer('tokens_transferred');
            $table->enum('status',['pending','completed','canceled']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exchanges');
    }
};

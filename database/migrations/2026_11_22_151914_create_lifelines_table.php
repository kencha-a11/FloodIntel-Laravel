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
        Schema::create('lifelines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sitrep_id')->constrained()->cascadeOnDelete();
            $table->enum('category', ['road', 'power', 'comms', 'water']);
            $table->string('name');
            $table->string('status')->nullable();
            $table->string('interrupted_at')->nullable();
            $table->string('restored_at')->nullable();
            $table->string('remarks')->nullable();
            $table->timestamps();

            $table->index(['sitrep_id', 'category']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lifelines');
    }
};
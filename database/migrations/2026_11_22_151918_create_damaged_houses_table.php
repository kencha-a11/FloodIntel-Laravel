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
        Schema::create('damaged_houses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sitrep_id')->constrained()->cascadeOnDelete();
            $table->string('barangay');
            $table->unsignedInteger('partially_damaged')->default(0);
            $table->unsignedInteger('totally_damaged')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('damaged_houses');
    }
};
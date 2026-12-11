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
        Schema::create('evacuations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sitrep_id')->constrained()->cascadeOnDelete();
            $table->string('barangay');
            $table->unsignedInteger('no_barangays')->default(0);
            $table->unsignedInteger('families')->default(0);
            $table->unsignedInteger('persons')->default(0);
            $table->unsignedInteger('centers')->default(0);
            $table->date('evacuation_date')->nullable();
            $table->string('remarks')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('evacuations');
    }
};
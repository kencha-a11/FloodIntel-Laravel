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
        Schema::create('affected_populations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sitrep_id')->constrained()->cascadeOnDelete();
            $table->string('barangay');
            $table->unsignedInteger('centers')->default(0);
            $table->unsignedInteger('inside_families')->default(0);
            $table->unsignedInteger('inside_persons')->default(0);
            $table->unsignedInteger('outside_families')->default(0);
            $table->unsignedInteger('outside_persons')->default(0);
            $table->unsignedInteger('households')->default(0);
            $table->unsignedInteger('affected_families')->default(0);
            $table->unsignedInteger('affected_individuals')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('affected_populations');
    }
};
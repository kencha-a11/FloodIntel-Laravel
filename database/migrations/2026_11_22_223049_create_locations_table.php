<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('locations', function (Blueprint $table) {
            $table->id();
            $table->string('psgc_code')->unique();
            $table->string('province')->default('Pampanga');
            $table->string('municipality')->default('Apalit');
            $table->string('barangay');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['municipality', 'barangay']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('locations');
    }
};
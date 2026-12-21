<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('affected_populations', function (Blueprint $table) {
            $table->unsignedInteger('centers')->nullable()->default(null)->change();
            $table->unsignedInteger('inside_families')->nullable()->default(null)->change();
            $table->unsignedInteger('inside_persons')->nullable()->default(null)->change();
            $table->unsignedInteger('outside_families')->nullable()->default(null)->change();
            $table->unsignedInteger('outside_persons')->nullable()->default(null)->change();
        });
    }

    public function down(): void
    {
        Schema::table('affected_populations', function (Blueprint $table) {
            $table->unsignedInteger('centers')->nullable(false)->default(0)->change();
            $table->unsignedInteger('inside_families')->nullable(false)->default(0)->change();
            $table->unsignedInteger('inside_persons')->nullable(false)->default(0)->change();
            $table->unsignedInteger('outside_families')->nullable(false)->default(0)->change();
            $table->unsignedInteger('outside_persons')->nullable(false)->default(0)->change();
        });
    }
};
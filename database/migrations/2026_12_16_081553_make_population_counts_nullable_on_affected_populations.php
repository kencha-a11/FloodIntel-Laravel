<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('affected_populations', function (Blueprint $table) {
            $table->unsignedInteger('households')->nullable()->change();
            $table->unsignedInteger('affected_individuals')->nullable()->change();
        });
    }

    public function down(): void
    {
        DB::table('affected_populations')
            ->whereNull('households')
            ->update(['households' => 0]);

        DB::table('affected_populations')
            ->whereNull('affected_individuals')
            ->update(['affected_individuals' => 0]);

        Schema::table('affected_populations', function (Blueprint $table) {
            $table->unsignedInteger('households')->nullable(false)->change();
            $table->unsignedInteger('affected_individuals')->nullable(false)->change();
        });
    }
};

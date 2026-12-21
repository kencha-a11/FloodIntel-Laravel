<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasColumn('damage_costs', 'remarks')) {
            Schema::table('damage_costs', function (Blueprint $table) {
                $table->text('remarks')->nullable();
            });
        }
    }

    public function down(): void
    {
        Schema::table('damage_costs', function (Blueprint $table) {
            $table->dropColumn('remarks');
        });
    }
};

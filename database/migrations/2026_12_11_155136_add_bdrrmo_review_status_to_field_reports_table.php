<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('field_reports', function (Blueprint $table) {
            $table->string('bdrrmo_status')
                ->default('awaiting_review')
                ->index();
        });
    }

    public function down(): void
    {
        Schema::table('field_reports', function (Blueprint $table) {
            $table->dropColumn('bdrrmo_status');
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bdrrmo_sitreps', function (Blueprint $table) {
            $table->text('review_remarks')->nullable();
            $table->timestamp('resubmitted_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('bdrrmo_sitreps', function (Blueprint $table) {
            $table->dropColumn([
                'review_remarks',
                'resubmitted_at',
            ]);
        });
    }
};

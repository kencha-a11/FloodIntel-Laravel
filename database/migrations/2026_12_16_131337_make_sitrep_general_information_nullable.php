<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('sitreps', function (Blueprint $table) {
            $table->string('addressee')->nullable()->default(null)->change();
            $table->string('thru')->nullable()->default(null)->change();
            $table->string('from_name')->nullable()->default(null)->change();
            $table->string('from_title')->nullable()->default(null)->change();
            $table->string('subject', 500)->nullable()->default(null)->change();
            $table->dateTime('as_of')->nullable()->default(null)->change();
            $table->string('weather_source')->nullable()->default(null)->change();
        });
    }

    public function down(): void
    {
        Schema::table('sitreps', function (Blueprint $table) {
            $table->string('addressee')->default('CHAIRPERSON, MDRRMC')->nullable(false)->change();
            $table->string('thru')->default('GLENN J. DANTING')->nullable(false)->change();
            $table->string('from_name')->default('CESAR M. CARLOS')->nullable(false)->change();
            $table->string('from_title')->default('Municipal DRRM Officer')->nullable(false)->change();
            $table->string('subject', 500)->nullable(false)->change();
            $table->dateTime('as_of')->nullable(false)->change();
            $table->string('weather_source')->default('DOST PAG-ASA')->nullable(false)->change();
        });
    }
};

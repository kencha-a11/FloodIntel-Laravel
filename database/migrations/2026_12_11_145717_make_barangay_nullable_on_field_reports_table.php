<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('field_reports', function (Blueprint $table) {
            $table->string('barangay')->nullable()->change();
        });
    }

    public function down(): void
    {
        // Do not restore NOT NULL automatically:
        // existing reports may already have a null barangay.
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('field_reports', 'general_area')) {
            Schema::table('field_reports', function (Blueprint $table) {
                $table->string('general_area')->nullable()->after('barangay');
            });
        }

        // gps_accuracy_m already exists in the database.
        // Do not attempt to create it again.
    }

    public function down(): void
    {
        if (Schema::hasColumn('field_reports', 'general_area')) {
            Schema::table('field_reports', function (Blueprint $table) {
                $table->dropColumn('general_area');
            });
        }
    }
};

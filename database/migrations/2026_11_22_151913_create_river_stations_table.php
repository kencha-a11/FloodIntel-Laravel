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
            Schema::create('river_stations', function (Blueprint $table) {
                $table->id();
                $table->foreignId('sitrep_id')->constrained()->cascadeOnDelete();
                $table->string('station');
                $table->decimal('water_level', 5, 2);
                $table->decimal('alert_level', 5, 2);
                $table->decimal('alarm_level', 5, 2);
                $table->decimal('critical_level', 5, 2);
                $table->timestamps();
            });
        }

        /**
         * Reverse the migrations.
         */
        public function down(): void
        {
            Schema::dropIfExists('river_stations');
        }
    };

<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('sitreps', function (Blueprint $table) {
            $table->id();
            $table->string('report_no', 30)->unique();
            $table->string('addressee')->default('CHAIRPERSON, MDRRMC');
            $table->string('thru')->default('GLENN J. DANTING');
            $table->string('from_name')->default('CESAR M. CARLOS');
            $table->string('from_title')->default('Municipal DRRM Officer');
            $table->string('subject', 500);
            $table->dateTime('as_of');
            $table->text('weather_condition')->nullable();
            $table->string('weather_source')->default('DOST PAG-ASA');
            $table->enum('status', ['draft', 'final'])->default('draft');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['as_of', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sitreps');
    }
};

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
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained('patients')->cascadeOnDelete();
            $table->foreignId('dentist_id')->nullable()->constrained('dentists')->cascadeOnDelete();
            $table->string('appointment_type');
            $table->date('appointment_date');
            $table->string('day_of_week');
            $table->string('time')->nullable();
            $table->string('notes')->nullable();
            $table->enum('status', ['Pending', 'Confirmed', 'Completed', 'Cancelled']);
            $table->string('created_by');
            $table->string('cancelled_by')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};

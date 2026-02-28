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
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('treatment_record_id')->constrained('treatment_records')->cascadeOnDelete();
            $table->foreignId('patient_id')->nullable()->constrained('patients')->cascadeOnDelete();
            $table->string('invoice_no')->unique();
            $table->timestamp('payment_date');
            $table->decimal('payment_amount', 10, 2);
            $table->integer('discount')->nullable();
            $table->enum('payment_method', ['Cash', 'G-Cash', 'Credit Card'])->nullable();
            $table->decimal('grand_total', 10, 2)->nullable();
            $table->string('processed_by');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};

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
        Schema::create('patients', function (Blueprint $table) {
            $table->id();
            $table->string('patient_name')->unique();
            $table->enum('gender', ['Male', 'Female']);
            $table->integer('age');
            $table->string('phone_no');
            $table->string('email')->nullable();
            $table->text('address');
            $table->enum('status', ['Active', 'Archived'])->default('Active');
            $table->string('registered_by');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('patients');
    }
};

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
        Schema::create('clinic_infos', function (Blueprint $table) {
            $table->id();
            $table->string('clinic_name');
            $table->text('clinic_address');
            $table->string('contact_no');
            $table->string('clinic_email');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clinic_infos');
    }
};

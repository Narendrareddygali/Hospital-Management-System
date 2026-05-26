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
        Schema::create('triage_patients', function (Blueprint $table) {
            $table->id();
            $table->string('patient_name');
            $table->string('condition')->nullable();
            $table->unsignedTinyInteger('severity')->default(3); // 1-4
            $table->string('status')->default('waiting');        // waiting | admitted
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('triage_patients');
    }
};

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
        Schema::create('encounter_diagnoses', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('encounter_id')->constrained()->cascadeOnDelete();   // links die with the encounter
            $table->foreignId('diagnosis_id')->constrained()->restrictOnDelete();  // never delete a code in use
            $table->boolean('is_primary')->default(false);
            $table->timestamps();

            $table->unique(['encounter_id', 'diagnosis_id']);
        });

        DB::statement(
            'CREATE UNIQUE INDEX encounter_diagnoses_one_primary ON encounter_diagnoses (encounter_id) WHERE is_primary'
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('encounter_diagnoses');
    }
};

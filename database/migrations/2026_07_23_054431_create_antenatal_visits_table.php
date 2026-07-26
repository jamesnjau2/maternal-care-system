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
    Schema::create('antenatal_visits', function (Blueprint $table) {
        $table->id();
        $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
        $table->date('visit_date');
        $table->decimal('weight', 5, 2)->nullable();          // kg
        $table->string('blood_pressure')->nullable();          // e.g. "120/80"
        $table->integer('fetal_heart_rate')->nullable();        // bpm
        $table->string('urinalysis')->nullable();
        $table->boolean('tetanus_toxoid_given')->default(false);
        $table->string('supplementation')->nullable();          // e.g. "iron, folic acid"
        $table->text('complications_noted')->nullable();
        $table->boolean('high_risk_flag')->default(false);
        $table->date('next_appointment_date')->nullable();
        $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('antenatal_visits');
    }
};

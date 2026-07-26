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
    Schema::create('complications', function (Blueprint $table) {
        $table->id();
        $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
        $table->enum('type', ['antenatal', 'postnatal_maternal', 'neonatal']);
        $table->text('description');
        $table->date('date_identified');
        $table->boolean('high_risk_flag')->default(false);
        $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('complications');
    }
};

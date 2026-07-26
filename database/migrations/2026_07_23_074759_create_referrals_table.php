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
    Schema::create('referrals', function (Blueprint $table) {
        $table->id();
        $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
        $table->foreignId('complication_id')->nullable()->constrained()->nullOnDelete();
        $table->string('reason');
        $table->string('receiving_facility');
        $table->date('referral_date');
        $table->enum('outcome', ['pending', 'admitted', 'treated_and_returned', 'deceased'])->default('pending');
        $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('referrals');
}
};

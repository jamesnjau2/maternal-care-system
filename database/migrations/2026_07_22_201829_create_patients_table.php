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
            $table->string('patient_id')->unique();
            $table->string('anc_card_number')->unique();
            $table->string('name');
            $table->date('date_of_birth');
            $table->string('id_number')->unique();
            $table->string('contact');
            $table->string('next_of_kin');
            $table->date('lmp_date')->nullable();      // last menstrual period
            $table->date('edd')->nullable();            // expected date of delivery
            $table->foreignId('facility_id')->nullable()->constrained()->nullOnDelete();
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

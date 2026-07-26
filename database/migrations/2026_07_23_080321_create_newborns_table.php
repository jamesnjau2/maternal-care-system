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
    Schema::create('newborns', function (Blueprint $table) {
        $table->id();
        $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
        $table->date('date_of_birth');
        $table->decimal('weight', 5, 2); // kg
        $table->enum('sex', ['male', 'female']);
        $table->enum('feeding_method', ['breastfeeding', 'formula', 'mixed']);
        $table->unsignedTinyInteger('apgar_score_1min')->nullable();
        $table->unsignedTinyInteger('apgar_score_5min')->nullable();
        $table->text('notes')->nullable();
        $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('newborns');
}
};

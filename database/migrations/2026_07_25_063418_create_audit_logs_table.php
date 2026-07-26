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
    Schema::create('audit_logs', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
        $table->string('action'); // e.g. "created", "updated", "deleted", "logged_in"
        $table->string('model_type')->nullable(); // e.g. "Patient", "AntenatalVisit"
        $table->unsignedBigInteger('model_id')->nullable();
        $table->text('description')->nullable();
        $table->string('ip_address')->nullable();
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('audit_logs');
}
};

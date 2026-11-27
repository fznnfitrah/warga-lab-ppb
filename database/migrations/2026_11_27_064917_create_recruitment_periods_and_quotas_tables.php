<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recruitment_periods', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // misal: "Rekrutmen Asisten Lab Genap 2026/2027 (Pasca-UTS)"
            $table->string('semester')->nullable(); // misal: "Genap"
            $table->string('academic_year')->nullable(); // misal: "2026/2027"
            $table->date('registration_start')->nullable();
            $table->date('registration_end')->nullable();
            $table->string('status')->default('draft'); // draft, open, closed
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('quotas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('recruitment_period_id')->constrained()->cascadeOnDelete();
            $table->string('label'); // misal: "Kuota Umum" atau nama mata kuliah/praktikum
            $table->unsignedInteger('target_count')->default(0); // kuota awal/rencana
            $table->unsignedInteger('approved_count')->default(0); // kuota final setelah koordinasi lab
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quotas');
        Schema::dropIfExists('recruitment_periods');
    }
};

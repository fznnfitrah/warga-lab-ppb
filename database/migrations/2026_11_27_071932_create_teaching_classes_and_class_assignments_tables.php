<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('teaching_classes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('recruitment_period_id')->constrained()->cascadeOnDelete();
            $table->string('course_name'); // misal: "Struktur Data", "Pemrograman Berorientasi Objek"
            $table->string('class_code', 50); // misal: "IF-2A", "SI-3B"
            $table->string('day_of_week', 20); // Senin, Selasa, Rabu, Kamis, Jumat, Sabtu
            $table->time('start_time');
            $table->time('end_time');
            $table->string('room')->nullable();
            $table->unsignedInteger('assistant_quota')->default(1);
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('class_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('teaching_class_id')->constrained()->cascadeOnDelete();
            $table->foreignId('application_id')->constrained()->cascadeOnDelete();
            $table->string('status')->default('selected'); // selected, cancelled
            $table->timestamp('assigned_at')->nullable();
            $table->timestamps();

            $table->unique(['teaching_class_id', 'application_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('class_assignments');
        Schema::dropIfExists('teaching_classes');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('test_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('recruitment_period_id')->constrained()->cascadeOnDelete();
            $table->string('title'); // misal: "Tes Tulis & Pemrograman", "Microteaching", "Wawancara"
            $table->dateTime('scheduled_at');
            $table->string('location')->nullable(); // ruang lab / link meeting
            $table->text('instructions')->nullable();
            $table->timestamps();
        });

        Schema::create('assessments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->constrained()->cascadeOnDelete();
            $table->boolean('attended_all_tests')->default(false);
            $table->decimal('technical_score', 5, 2)->nullable();
            $table->decimal('teaching_score', 5, 2)->nullable();
            $table->decimal('interview_score', 5, 2)->nullable();
            $table->decimal('final_score', 5, 2)->nullable();
            $table->string('final_status')->default('pending'); // pending, accepted, rejected
            $table->string('acceptance_confirmation')->default('pending'); // pending, confirmed, declined
            $table->timestamp('confirmed_at')->nullable();
            $table->text('evaluator_notes')->nullable();
            $table->timestamps();

            $table->unique('application_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assessments');
        Schema::dropIfExists('test_schedules');
    }
};

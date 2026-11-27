<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('recruitment_period_id')->constrained()->cascadeOnDelete();
            $table->string('nim', 30);
            $table->year('angkatan');
            $table->string('phone', 30)->nullable();
            $table->string('portfolio_or_link')->nullable();
            $table->text('motivation')->nullable();
            $table->string('admin_status')->default('pending'); // pending, passed, failed
            $table->text('admin_notes')->nullable();
            $table->boolean('hardcopy_submitted')->default(false);
            $table->timestamp('hardcopy_submitted_at')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['user_id', 'recruitment_period_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};

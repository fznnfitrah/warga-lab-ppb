<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            $table->unique(['recruitment_period_id', 'nim'], 'applications_period_nim_unique');
        });

        Schema::table('teaching_classes', function (Blueprint $table) {
            $table->unique(['recruitment_period_id', 'class_code'], 'teaching_classes_period_code_unique');
        });
    }

    public function down(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            $table->dropUnique('applications_period_nim_unique');
        });

        Schema::table('teaching_classes', function (Blueprint $table) {
            $table->dropUnique('teaching_classes_period_code_unique');
        });
    }
};

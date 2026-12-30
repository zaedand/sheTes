<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ibpr_reports', function (Blueprint $table) {
            $table->id();
            $table->string('report_code', 50)->unique();
            $table->date('report_date')->index('idx_ibprr_report_date');
            $table->foreignId('reporter_id')->constrained('users');
            $table->foreignId('division_id')->constrained('divisions');
            $table->foreignId('division_line_id')->nullable()->constrained('division_lines');
            $table->string('location_note', 255)->nullable();

            // Multi-select 4M+1E hazard factors (man, machine, method, material, environment)
            $table->json('hazard_factors');
            $table->text('description');
            $table->text('cause')->nullable();
            $table->text('effect')->nullable();
            $table->text('existing_control')->nullable();
            $table->text('planned_control')->nullable();
            $table->string('control_type', 40)->nullable();

            // Server-computed risk scoring
            $table->unsignedTinyInteger('severity_value')->nullable();
            $table->unsignedTinyInteger('likelihood_value')->nullable();
            $table->unsignedTinyInteger('frequency_value')->nullable();
            $table->unsignedTinyInteger('risk_point')->nullable();
            $table->foreignId('risk_level_id')->nullable()->constrained('risk_levels');

            // Follow-up repair info (PIC is always a division)
            $table->text('repair_description')->nullable();
            $table->foreignId('repair_pic_division_id')->nullable()->constrained('divisions');
            $table->date('repair_plan_date')->nullable();
            $table->date('repair_done_date')->nullable();

            // Verification status & rejection details
            $table->string('status', 30)->default('waiting_spv');
            $table->dateTime('submitted_at')->useCurrent();
            $table->dateTime('verified_at')->nullable();
            $table->dateTime('rejected_at')->nullable();
            $table->text('rejection_note')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index('status', 'idx_ibprr_status');
            $table->index(['division_id', 'report_date'], 'idx_ibprr_division_date');
            $table->index(['division_id', 'status'], 'idx_ibprr_division_status');
            $table->index('reporter_id', 'idx_ibprr_reporter');
            $table->index('submitted_at', 'idx_ibprr_submitted');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ibpr_reports');
    }
};

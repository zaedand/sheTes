<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ibpr_report_verifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('report_id')->constrained('ibpr_reports');
            $table->string('stage', 20);
            $table->unsignedTinyInteger('round')->default(1);
            $table->string('status', 20)->default('pending');
            $table->foreignId('verifier_id')->nullable()->constrained('users');
            $table->text('note')->nullable();
            $table->dateTime('verified_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['report_id', 'stage', 'round'], 'uq_ibprrv_report_stage_round');
            $table->index(['stage', 'status'], 'idx_ibprrv_stage_status');
            $table->index('verifier_id', 'idx_ibprrv_verifier');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ibpr_report_verifications');
    }
};

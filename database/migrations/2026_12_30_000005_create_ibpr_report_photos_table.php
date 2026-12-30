<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ibpr_report_photos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('report_id')->constrained('ibpr_reports');
            $table->string('phase', 10);
            $table->string('file_path', 255);
            $table->string('caption', 150)->nullable();
            $table->foreignId('uploaded_by')->constrained('users');
            $table->dateTime('uploaded_at')->useCurrent();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['report_id', 'phase'], 'idx_ibprrp_report_phase');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ibpr_report_photos');
    }
};

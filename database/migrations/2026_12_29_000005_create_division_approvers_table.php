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
        Schema::create('division_approvers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('division_id')->constrained('divisions');
            $table->string('approver_role', 30);
            $table->foreignId('user_id')->constrained('users');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();

            // Allows multiple active supervisors per division (e.g., PPIC: Jupron/Wahyu, D55L: Taslimah/Rita)
            $table->unique(['division_id', 'approver_role', 'user_id'], 'uq_da_division_role_user');
            $table->index(['division_id', 'approver_role', 'is_active'], 'idx_da_division_role_active');
            $table->index('user_id', 'idx_da_user');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('division_approvers');
    }
};

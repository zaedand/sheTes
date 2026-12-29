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
        Schema::create('division_lines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('division_id')->constrained('divisions');
            $table->string('division_name', 100);
            $table->string('line_code', 50);
            $table->string('line_number', 20);
            $table->string('name', 150);
            $table->string('description', 255)->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true)->index('idx_dl_active');
            $table->timestamps();
            $table->softDeletes();

            $table->index('division_id', 'idx_dl_division');
            $table->unique(['division_id', 'line_code'], 'uq_dl_division_code');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('division_lines');
    }
};

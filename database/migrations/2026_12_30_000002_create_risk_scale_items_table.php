<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('risk_scale_items', function (Blueprint $table) {
            $table->id();
            $table->string('applies_to', 20)->default('ibpr');
            $table->string('scale_type', 20);
            $table->string('label', 100);
            $table->unsignedTinyInteger('value');
            $table->text('standard')->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['applies_to', 'scale_type', 'value'], 'uq_rsi');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('risk_scale_items');
    }
};

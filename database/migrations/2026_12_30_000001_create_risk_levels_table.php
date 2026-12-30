<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('risk_levels', function (Blueprint $table) {
            $table->id();
            $table->string('code', 5)->unique();
            $table->unsignedTinyInteger('min_point');
            $table->unsignedTinyInteger('max_point');
            $table->string('evaluation', 255)->nullable();
            $table->string('priority_action', 255)->nullable();
            $table->string('color', 20)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('risk_levels');
    }
};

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
        Schema::table('users', function (Blueprint $table) {
            $table->string('username', 100)->nullable()->unique()->after('id');
            $table->foreignId('role_id')->nullable()->after('password')->constrained('roles');
            $table->foreignId('division_id')->nullable()->after('role_id')->constrained('divisions');
            $table->string('phone', 30)->nullable()->after('division_id');
            $table->string('avatar_url', 255)->nullable()->after('phone');
            $table->boolean('is_active')->default(true)->after('avatar_url');
            $table->dateTime('last_login_at')->nullable()->after('is_active');
            $table->softDeletes();

            $table->index('role_id', 'idx_users_role');
            $table->index('division_id', 'idx_users_division');
            $table->index('is_active', 'idx_users_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex('idx_users_role');
            $table->dropIndex('idx_users_division');
            $table->dropIndex('idx_users_active');
            $table->dropConstrainedForeignId('division_id');
            $table->dropConstrainedForeignId('role_id');
            $table->dropColumn(['username', 'phone', 'avatar_url', 'is_active', 'last_login_at']);
            $table->dropSoftDeletes();
        });
    }
};

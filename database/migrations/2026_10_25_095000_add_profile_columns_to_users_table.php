<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('username', 50)->unique()->after('id');
            $table->string('avatar_path')->nullable()->after('password');
            $table->string('role', 20)->default('user')->after('avatar_path');
            $table->boolean('is_blocked')->default(false)->after('role');
            $table->string('name', 100)->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['username']);
            $table->dropColumn(['username', 'avatar_path', 'role', 'is_blocked']);
            $table->string('name')->nullable(false)->change();
        });
    }
};

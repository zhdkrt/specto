<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('countries', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique();
            $table->char('code', 2)->unique();
            $table->timestamps();
        });

        Schema::create('country_title', function (Blueprint $table) {
            $table->foreignId('country_id')->constrained()->cascadeOnDelete();
            $table->foreignId('title_id')->constrained()->cascadeOnDelete();

            $table->primary(['country_id', 'title_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('country_title');
        Schema::dropIfExists('countries');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('titles', function (Blueprint $table) {
            $table->id();
            $table->string('type', 10);
            $table->string('title');
            $table->string('original_title')->nullable();
            $table->string('slug')->unique();
            $table->text('description');
            $table->unsignedSmallInteger('release_year');
            $table->unsignedSmallInteger('end_year')->nullable();
            $table->unsignedTinyInteger('age_rating');
            $table->string('director')->nullable();
            $table->text('cast')->nullable();
            $table->string('poster_path')->nullable();
            $table->string('backdrop_path')->nullable();
            $table->string('trailer_url', 2048)->nullable();
            $table->foreignId('video_id')->nullable()->unique()->constrained('videos')->restrictOnDelete();
            $table->boolean('is_published')->default(false);
            $table->boolean('is_featured')->default(false);
            $table->timestamp('published_at')->nullable();
            $table->timestamps();

            $table->index(['is_published', 'type', 'published_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('titles');
    }
};

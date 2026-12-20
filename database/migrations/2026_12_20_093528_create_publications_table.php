<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('publications', function (Blueprint $table) {
            $table->id();
            $table->string('type', 20);
            $table->string('title_ar', 250);
            $table->string('title_en', 250)->nullable();
            $table->string('cover_url', 1000)->nullable();
            $table->string('url', 1000);
            $table->date('published_on');
            $table->boolean('is_published')->default(true);
            $table->timestamps();

            $table->index(['is_published', 'published_on']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('publications');
    }
};

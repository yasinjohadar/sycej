<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('membership_applications', function (Blueprint $table) {
            $table->id();
            $table->string('category', 20);
            $table->string('full_name', 150);
            $table->string('email', 190);
            $table->string('phone', 40);
            $table->string('country', 100);
            $table->string('city', 100);
            $table->string('qualification', 150);
            $table->string('specialization', 150);
            $table->unsignedSmallInteger('years_of_experience')->default(0);
            $table->string('employer', 190)->nullable();
            $table->text('motivation');
            $table->string('cv_path', 500)->nullable();
            $table->string('cv_original_name', 255)->nullable();
            $table->string('locale', 5)->default('ar');
            $table->string('status', 20)->default('pending');
            $table->text('review_note')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamp('consented_at');
            $table->timestamps();

            $table->index(['status', 'created_at']);
            $table->index('category');
            $table->index('email');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('membership_applications');
    }
};

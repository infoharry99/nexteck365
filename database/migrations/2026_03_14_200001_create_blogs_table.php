<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('blogs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')->constrained('businesses')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('title');
            $table->string('slug');
            $table->text('excerpt')->nullable();
            $table->longText('content');
            $table->string('featured_image')->nullable();
            $table->date('published_date');
            $table->enum('status', ['draft', 'scheduled', 'published'])->default('draft');
            $table->boolean('is_posted_on_website')->default(false);
            $table->timestamp('posted_on_website_at')->nullable();
            $table->boolean('ai_generated')->default(false);
            $table->string('seo_keywords')->nullable();
            $table->softDeletes();
            $table->timestamps();

            $table->index(['business_id', 'published_date']);
            $table->index(['business_id', 'is_posted_on_website']);
            $table->index(['business_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blogs');
    }
};

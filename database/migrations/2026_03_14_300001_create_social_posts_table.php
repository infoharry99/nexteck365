<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('social_posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')->constrained('businesses')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('title'); // Hook / internal headline
            $table->longText('caption'); // Full copy with emojis & hashtags
            $table->enum('media_type', ['image', 'video'])->default('image');
            $table->string('media_url')->nullable();
            $table->date('scheduled_date');
            $table->json('platforms')->nullable(); // ['instagram', 'facebook', 'linkedin', 'tiktok']
            $table->enum('status', ['draft', 'scheduled', 'ready', 'published'])->default('scheduled');

            // Platform-specific "Mark as Done" flags & timestamps
            $table->boolean('is_instagram_posted')->default(false);
            $table->timestamp('instagram_posted_at')->nullable();

            $table->boolean('is_facebook_posted')->default(false);
            $table->timestamp('facebook_posted_at')->nullable();

            $table->boolean('is_linkedin_posted')->default(false);
            $table->timestamp('linkedin_posted_at')->nullable();

            $table->boolean('is_tiktok_posted')->default(false);
            $table->timestamp('tiktok_posted_at')->nullable();

            $table->boolean('ai_generated')->default(false);
            $table->text('hashtags')->nullable();
            $table->softDeletes();
            $table->timestamps();

            $table->index(['business_id', 'scheduled_date']);
            $table->index(['business_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('social_posts');
    }
};

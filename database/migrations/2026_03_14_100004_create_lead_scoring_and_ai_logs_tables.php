<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lead_scores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')->constrained('businesses')->cascadeOnDelete();
            $table->foreignId('contact_id')->constrained('contacts')->cascadeOnDelete();
            $table->integer('score')->default(0);
            $table->enum('category', ['Hot', 'Warm', 'Medium', 'Low'])->default('Low');
            $table->integer('industry_match')->default(0);
            $table->integer('service_relevance')->default(0);
            $table->integer('target_audience_match')->default(0);
            $table->integer('company_size_match')->default(0);
            $table->string('business_compatibility')->default('Low');
            $table->text('summary')->nullable();
            $table->json('opportunities')->nullable();
            $table->json('reasons')->nullable();
            $table->text('recommendation')->nullable();
            $table->json('missing_information')->nullable();
            $table->integer('confidence')->default(0);
            $table->integer('tokens_used')->default(0);
            $table->decimal('cost_estimate', 8, 4)->default(0);
            $table->boolean('is_latest')->default(true);
            $table->timestamps();

            $table->index(['business_id', 'contact_id']);
            $table->index(['business_id', 'category']);
            $table->index(['business_id', 'score']);
            $table->index(['contact_id', 'is_latest']);
        });

        Schema::create('ai_analysis_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')->constrained('businesses')->cascadeOnDelete();
            $table->foreignId('contact_id')->nullable()->constrained('contacts')->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action_type')->default('lead_scoring'); // lead_scoring, email_generation, reply_classification
            $table->longText('prompt');
            $table->longText('raw_response')->nullable();
            $table->enum('status', ['success', 'failed'])->default('success');
            $table->text('error_message')->nullable();
            $table->integer('tokens_prompt')->default(0);
            $table->integer('tokens_completion')->default(0);
            $table->string('model')->default('gpt-4o-mini');
            $table->timestamps();

            $table->index(['business_id', 'action_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_analysis_logs');
        Schema::dropIfExists('lead_scores');
    }
};

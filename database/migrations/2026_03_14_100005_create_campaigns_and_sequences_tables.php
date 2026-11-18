<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('email_accounts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')->constrained('businesses')->cascadeOnDelete();
            $table->string('name');
            $table->enum('provider', ['smtp', 'ses', 'sendgrid'])->default('smtp');
            $table->string('sending_email');
            $table->string('sending_name');
            $table->string('smtp_host')->nullable();
            $table->integer('smtp_port')->nullable();
            $table->string('smtp_username')->nullable();
            $table->text('smtp_password')->nullable(); // Encrypted
            $table->enum('encryption', ['tls', 'ssl', 'none'])->default('tls');
            $table->string('sending_domain')->nullable();
            $table->integer('daily_limit')->default(500);
            $table->integer('hourly_limit')->default(50);
            $table->integer('sent_today')->default(0);
            $table->integer('sent_this_hour')->default(0);
            $table->boolean('warmup_enabled')->default(false);
            $table->integer('warmup_day')->default(1);
            $table->integer('warmup_daily_limit')->default(20);
            $table->enum('spf_status', ['valid', 'invalid', 'pending'])->default('pending');
            $table->enum('dkim_status', ['valid', 'invalid', 'pending'])->default('pending');
            $table->enum('dmarc_status', ['valid', 'invalid', 'pending'])->default('pending');
            $table->enum('status', ['active', 'paused', 'error'])->default('active');
            $table->text('last_error')->nullable();
            $table->timestamps();

            $table->index(['business_id', 'status']);
        });

        Schema::create('email_templates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')->constrained('businesses')->cascadeOnDelete();
            $table->string('title');
            $table->string('subject');
            $table->longText('body');
            $table->enum('type', ['general', 'step1', 'step2', 'step3', 'step4'])->default('general');
            $table->timestamps();
        });

        Schema::create('campaigns', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')->constrained('businesses')->cascadeOnDelete();
            $table->foreignId('email_account_id')->nullable()->constrained('email_accounts')->nullOnDelete();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('objective')->nullable();
            $table->integer('min_lead_score')->default(0);
            $table->integer('max_lead_score')->default(100);
            $table->json('target_industries')->nullable();
            $table->json('target_countries')->nullable();
            $table->json('target_tags')->nullable();
            $table->json('lead_categories')->nullable();
            $table->timestamp('scheduled_at')->nullable();
            $table->string('timezone')->default('UTC');
            $table->enum('status', ['draft', 'active', 'paused', 'completed'])->default('draft');
            $table->timestamps();

            $table->index(['business_id', 'status']);
        });

        Schema::create('email_sequence_steps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('campaign_id')->constrained('campaigns')->cascadeOnDelete();
            $table->integer('step_number'); // 1, 2, 3, 4
            $table->string('step_title')->nullable();
            $table->integer('delay_days')->default(0); // e.g. 0 for Day 1, 4 for Day 5, 8 for Day 9, 13 for Day 14
            $table->integer('delay_hours')->default(0);
            $table->time('preferred_send_time')->nullable();
            $table->string('subject');
            $table->longText('body_template');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['campaign_id', 'step_number']);
        });

        Schema::create('campaign_contacts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('campaign_id')->constrained('campaigns')->cascadeOnDelete();
            $table->foreignId('contact_id')->constrained('contacts')->cascadeOnDelete();
            $table->integer('current_step')->default(0);
            $table->enum('status', ['enrolled', 'in_progress', 'completed', 'replied', 'unsubscribed', 'bounced', 'failed'])->default('enrolled');
            $table->timestamp('next_send_at')->nullable();
            $table->timestamp('enrolled_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->unique(['campaign_id', 'contact_id']);
            $table->index(['campaign_id', 'status']);
            $table->index(['status', 'next_send_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('campaign_contacts');
        Schema::dropIfExists('email_sequence_steps');
        Schema::dropIfExists('campaigns');
        Schema::dropIfExists('email_templates');
        Schema::dropIfExists('email_accounts');
    }
};

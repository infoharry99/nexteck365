<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('businesses', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('website')->nullable();
            $table->string('business_type')->nullable();
            $table->string('industry')->nullable();
            $table->string('business_category')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->text('address')->nullable();
            $table->string('logo')->nullable();
            $table->enum('status', ['active', 'inactive', 'suspended'])->default('active');
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('business_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')->constrained('businesses')->cascadeOnDelete();
            $table->string('business_type')->nullable();
            $table->string('industry')->nullable();
            $table->string('category')->nullable();
            $table->text('description')->nullable();
            $table->text('products_services')->nullable();
            $table->text('target_audience')->nullable();
            $table->text('ideal_customer_profile')->nullable();
            $table->json('target_industries')->nullable();
            $table->json('target_company_size')->nullable();
            $table->json('target_countries')->nullable();
            $table->json('target_locations')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('business_profiles');
        Schema::dropIfExists('businesses');
    }
};

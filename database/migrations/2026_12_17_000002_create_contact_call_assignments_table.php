<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contact_call_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')->constrained('businesses')->cascadeOnDelete();
            $table->foreignId('contact_id')->constrained('contacts')->cascadeOnDelete();
            $table->foreignId('telecaller_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('assigned_by')->nullable()->constrained('users')->nullOnDelete();
            $table->date('assigned_date');
            $table->string('call_status', 50)->default('pending');
            $table->text('remark')->nullable();
            $table->timestamp('called_at')->nullable();
            $table->timestamps();

            $table->unique(['business_id', 'contact_id', 'telecaller_id', 'assigned_date'], 'cca_biz_contact_tele_date_unique');
            $table->index(['business_id', 'assigned_date']);
            $table->index(['telecaller_id', 'assigned_date']);
            $table->index(['business_id', 'call_status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_call_assignments');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('leads', function (Blueprint $table): void {
            $table->id();
            $table->string('model')->nullable();
            $table->foreignId('selected_offer_id')->nullable()->constrained('offers')->nullOnDelete();
            $table->string('name');
            $table->string('city');
            $table->string('mobile', 25);
            $table->string('email')->nullable();
            $table->string('vehicle_reg_no', 50)->nullable();
            $table->string('enquiry_type', 60)->default('Best Offer');
            $table->string('source', 60)->default('Website');
            $table->string('utm_source', 100)->nullable();
            $table->string('utm_medium', 100)->nullable();
            $table->string('utm_campaign', 100)->nullable();
            $table->string('status', 30)->default('new');
            $table->string('crm_status', 30)->default('pending');
            $table->text('crm_response')->nullable();
            $table->timestamp('crm_synced_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['status', 'created_at']);
            $table->index(['crm_status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leads');
    }
};

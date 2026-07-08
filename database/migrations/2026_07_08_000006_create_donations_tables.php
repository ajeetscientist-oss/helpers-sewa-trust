<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('campaigns', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description');
            $table->decimal('target_amount', 12, 2);
            $table->decimal('raised_amount', 12, 2)->default(0);
            $table->unsignedInteger('donor_count')->default(0);
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->string('status', 15)->default('draft')->index();
            $table->string('featured_image')->nullable();
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('donations', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('donor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('campaign_id')->nullable()->constrained()->nullOnDelete();
            $table->decimal('amount', 10, 2);
            $table->string('currency', 5)->default('INR');
            $table->string('payment_method', 15);
            $table->string('transaction_id')->nullable()->index();
            $table->json('gateway_response')->nullable();
            $table->string('status', 10)->default('pending')->index();
            $table->string('receipt_number')->unique()->nullable();
            $table->boolean('is_anonymous')->default(false);
            $table->string('donor_name');
            $table->string('donor_email')->nullable();
            $table->string('donor_phone', 15)->nullable();
            $table->string('donor_pan', 12)->nullable();
            $table->string('certificate_80g')->nullable();
            $table->text('notes')->nullable();
            $table->timestamp('donated_at');
            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'donated_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('donations');
        Schema::dropIfExists('campaigns');
    }
};

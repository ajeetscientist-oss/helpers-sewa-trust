<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('blood_donors', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('blood_group', 5)->index();
            $table->date('last_donation_date')->nullable();
            $table->unsignedInteger('total_donations')->default(0);
            $table->decimal('weight_kg', 5, 2)->nullable();
            $table->boolean('is_available')->default(true)->index();
            $table->string('health_status', 20)->default('fit');
            $table->text('health_notes')->nullable();
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->date('can_donate_after')->nullable()->index();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['blood_group', 'is_available']);
            $table->index(['blood_group', 'can_donate_after']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blood_donors');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('blood_camps', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description');
            $table->string('organizer');
            $table->string('venue');
            $table->text('address');
            $table->string('city', 100)->index();
            $table->string('district', 100);
            $table->string('state', 100);
            $table->date('date')->index();
            $table->time('start_time');
            $table->time('end_time');
            $table->unsignedInteger('max_donors')->nullable();
            $table->unsignedInteger('registered_count')->default(0);
            $table->unsignedInteger('actual_donors')->default(0);
            $table->string('status', 15)->default('upcoming')->index();
            $table->string('contact_name');
            $table->string('contact_phone', 15);
            $table->string('featured_image')->nullable();
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('blood_camp_registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('blood_camp_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('blood_group', 5);
            $table->string('status', 15)->default('registered');
            $table->timestamp('donated_at')->nullable();
            $table->timestamps();

            $table->unique(['blood_camp_id', 'user_id']);
        });

        Schema::create('blood_donations', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('donor_id')->constrained('blood_donors')->cascadeOnDelete();
            $table->foreignId('blood_camp_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('blood_request_id')->nullable()->constrained()->nullOnDelete();
            $table->string('blood_group', 5);
            $table->string('component', 20)->default('whole_blood');
            $table->unsignedTinyInteger('units')->default(1);
            $table->date('donation_date');
            $table->string('donation_center');
            $table->string('certificate_number')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blood_donations');
        Schema::dropIfExists('blood_camp_registrations');
        Schema::dropIfExists('blood_camps');
    }
};

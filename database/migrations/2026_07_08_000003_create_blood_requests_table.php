<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('blood_requests', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('requested_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('patient_name');
            $table->unsignedTinyInteger('patient_age');
            $table->string('blood_group', 5)->index();
            $table->string('component', 20)->default('whole_blood');
            $table->unsignedTinyInteger('units_required')->default(1);
            $table->string('hospital_name');
            $table->text('hospital_address');
            $table->string('city', 100)->index();
            $table->string('district', 100)->index();
            $table->string('state', 100);
            $table->string('contact_name');
            $table->string('contact_phone', 15);
            $table->dateTime('required_before')->index();
            $table->string('urgency', 10)->default('normal')->index();
            $table->string('status', 15)->default('open')->index();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['blood_group', 'city', 'status']);
            $table->index(['status', 'urgency', 'required_before']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blood_requests');
    }
};

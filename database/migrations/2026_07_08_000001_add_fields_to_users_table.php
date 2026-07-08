<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->renameColumn('name', 'first_name');
            $table->string('last_name')->nullable()->after('first_name');
            $table->uuid('uuid')->unique()->after('last_name');
            $table->string('phone', 15)->unique()->nullable()->after('email');
            $table->string('avatar')->nullable()->after('password');
            $table->enum('gender', ['male', 'female', 'other'])->nullable()->after('avatar');
            $table->date('date_of_birth')->nullable()->after('gender');
            $table->text('address')->nullable()->after('date_of_birth');
            $table->string('city', 100)->nullable()->index()->after('address');
            $table->string('district', 100)->nullable()->index()->after('city');
            $table->string('state', 100)->nullable()->index()->after('district');
            $table->string('pincode', 10)->nullable()->after('state');
            $table->boolean('is_active')->default(true)->after('pincode');
            $table->timestamp('phone_verified_at')->nullable()->after('email_verified_at');
            $table->timestamp('last_login_at')->nullable()->after('phone_verified_at');
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropSoftDeletes();
            $table->renameColumn('first_name', 'name');
            $table->dropColumn([
                'last_name', 'uuid', 'phone', 'avatar', 'gender', 'date_of_birth',
                'address', 'city', 'district', 'state', 'pincode',
                'is_active', 'phone_verified_at', 'last_login_at',
            ]);
        });
    }
};

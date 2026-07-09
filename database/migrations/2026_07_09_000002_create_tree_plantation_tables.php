<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tree_drives', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description');
            $table->string('location');
            $table->date('date');
            $table->integer('target_trees')->default(100);
            $table->integer('planted_count')->default(0);
            $table->string('status', 15)->default('planned')->index();
            $table->string('banner_image')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('planted_trees', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('tree_drive_id')->nullable()->constrained('tree_drives')->nullOnDelete();
            $table->foreignId('sponsored_by_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('species')->index();
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->string('status', 15)->default('sapling')->index();
            $table->date('planted_date');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('planted_trees');
        Schema::dropIfExists('tree_drives');
    }
};

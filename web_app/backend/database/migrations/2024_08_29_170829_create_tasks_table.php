<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->enum('kind', ['INITIAL', 'ONGOING']);
                $table->enum('type', ['SOCIAL_SUBSCRIPTION', 'PROGRESS_TARGET']);
                $table->uuid('icon')->nullable();
                $table->string('title');
                $table->text('description')->nullable();
                $table->decimal('reward', 15, 3);
                $table->json('specs');
                $table->boolean('hidden')->default(false);
                $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};

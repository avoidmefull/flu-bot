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
                $table->enum('type', ['SOCIAL_SUBSCRIPTION', 'PROGRESS_TARGET', 'INTERNAL']);
                $table->uuid('icon');
                $table->string('title');
                $table->text('description')->nullable();
                $table->integer('reward');
                $table->string('specs');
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

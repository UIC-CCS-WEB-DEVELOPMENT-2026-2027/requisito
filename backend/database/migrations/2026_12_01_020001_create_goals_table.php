<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Parent entity from Week 1 TLA 1 blueprint (src/data/goals.json).
     */
    public function up(): void
    {
        Schema::create('goals', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 100)->unique();
            $table->string('title', 150);
            $table->text('description');
            $table->string('category', 100)->index();
            $table->text('audience');
            $table->string('agency', 150)->nullable();
            $table->enum('verification_status', ['unverified', 'verified', 'conflicting'])
                ->default('unverified')
                ->index();
            $table->boolean('is_demo')->default(false);
            $table->boolean('is_sample')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('goals');
    }
};

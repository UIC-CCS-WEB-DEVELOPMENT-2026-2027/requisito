<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Child entity from Week 1 TLA 1 blueprint (src/data/requirements.json).
     */
    public function up(): void
    {
        Schema::create('requirements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('goal_id')
                ->constrained()
                ->restrictOnDelete()
                ->cascadeOnUpdate();
            $table->string('slug', 120)->unique();
            $table->string('title', 150);
            $table->text('description');
            $table->text('notes')->nullable();
            $table->text('guide_instructions')->nullable();
            $table->enum('requirement_type', ['mandatory', 'conditional', 'recommended'])
                ->default('recommended')
                ->index();
            $table->unsignedSmallInteger('copies')->nullable();
            $table->unsignedSmallInteger('validity_months')->nullable();
            $table->boolean('time_sensitive')->default(false);
            $table->string('source_url', 500)->nullable();
            $table->string('application_url', 500)->nullable();
            $table->enum('verification_status', ['unverified', 'verified', 'conflicting'])
                ->default('unverified')
                ->index();
            $table->date('last_verified_at')->nullable();
            $table->unsignedInteger('revision')->default(1);
            $table->json('condition_rules')->nullable();
            $table->boolean('is_demo')->default(false);
            $table->timestamps();
        });

        // Enforce Week 1 MySQL CHECK constraints on MySQL 8.0.16+ / 9.x
        if (DB::getDriverName() === 'mysql') {
            DB::statement(
                'ALTER TABLE requirements '
                . 'ADD CONSTRAINT chk_requirements_copies_positive CHECK (copies IS NULL OR copies > 0), '
                . 'ADD CONSTRAINT chk_requirements_validity_positive CHECK (validity_months IS NULL OR validity_months > 0), '
                . 'ADD CONSTRAINT chk_requirements_revision_positive CHECK (revision >= 1)'
            );
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('requirements');
    }
};

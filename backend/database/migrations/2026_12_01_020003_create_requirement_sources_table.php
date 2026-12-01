<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Supporting 3NF entity from Week 1 TLA 1 blueprint (src/data/requirementSources.json).
     */
    public function up(): void
    {
        Schema::create('requirement_sources', function (Blueprint $table) {
            $table->id();
            $table->string('source_key', 100)->unique();
            $table->string('agency', 150)->index();
            $table->string('title', 200);
            $table->string('url', 500);
            $table->string('evidence_type', 120);
            $table->date('statement_date')->nullable();
            $table->date('effective_date')->nullable();
            $table->date('last_checked_at')->nullable();
            $table->enum('verification_status', ['unverified', 'verified', 'conflicting'])
                ->default('unverified');
            $table->text('limitations')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('requirement_sources');
    }
};

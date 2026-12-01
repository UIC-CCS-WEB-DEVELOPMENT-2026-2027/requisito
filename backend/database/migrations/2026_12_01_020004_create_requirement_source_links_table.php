<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * M:N junction table resolving requirements.sourceIds[] from Week 1 TLA 1 blueprint.
     */
    public function up(): void
    {
        Schema::create('requirement_source_links', function (Blueprint $table) {
            $table->foreignId('requirement_id')
                ->constrained('requirements')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
            $table->foreignId('requirement_source_id')
                ->constrained('requirement_sources')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
            $table->timestamp('created_at')->nullable()->useCurrent();

            $table->primary(['requirement_id', 'requirement_source_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('requirement_source_links');
    }
};

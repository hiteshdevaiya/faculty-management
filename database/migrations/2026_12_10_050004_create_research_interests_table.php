<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if ($this->createdByLegacyMigration()) {
            return;
        }

        Schema::create('research_interests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('faculty_profile_id')->constrained()->cascadeOnDelete();
            $table->string('name', 180);
            $table->string('normalized_name', 180);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
            $table->unique(['faculty_profile_id', 'normalized_name'], 'faculty_interest_unique');
            $table->index(['faculty_profile_id', 'sort_order', 'id'], 'interest_order_idx');
        });
    }

    public function down(): void
    {
        if (! $this->createdByLegacyMigration()) {
            Schema::dropIfExists('research_interests');
        }
    }

    private function createdByLegacyMigration(): bool
    {
        // Preserve tables owned by the original combined migration on existing installations.
        return Schema::hasTable('research_interests') && DB::table(config('database.migrations.table'))
            ->where('migration', '2026_12_10_050000_create_faculty_domain_tables')
            ->exists();
    }
};

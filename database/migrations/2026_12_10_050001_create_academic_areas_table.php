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

        Schema::create('academic_areas', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150)->unique();
            $table->string('slug', 160)->unique();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
            $table->index(['is_active', 'sort_order', 'name'], 'areas_public_options_idx');
        });
    }

    public function down(): void
    {
        if (! $this->createdByLegacyMigration()) {
            Schema::dropIfExists('academic_areas');
        }
    }

    private function createdByLegacyMigration(): bool
    {
        // Preserve tables owned by the original combined migration on existing installations.
        return Schema::hasTable('academic_areas') && DB::table(config('database.migrations.table'))
            ->where('migration', '2026_12_10_050000_create_faculty_domain_tables')
            ->exists();
    }
};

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

        Schema::create('educational_qualifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('faculty_profile_id')->constrained()->cascadeOnDelete();
            $table->string('degree', 150);
            $table->string('field_of_study', 180)->nullable();
            $table->string('institution', 200);
            $table->unsignedSmallInteger('completion_year')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
            $table->index(['faculty_profile_id', 'sort_order', 'id'], 'qualification_order_idx');
        });
    }

    public function down(): void
    {
        if (! $this->createdByLegacyMigration()) {
            Schema::dropIfExists('educational_qualifications');
        }
    }

    private function createdByLegacyMigration(): bool
    {
        // Preserve tables owned by the original combined migration on existing installations.
        return Schema::hasTable('educational_qualifications') && DB::table(config('database.migrations.table'))
            ->where('migration', '2026_12_10_050000_create_faculty_domain_tables')
            ->exists();
    }
};

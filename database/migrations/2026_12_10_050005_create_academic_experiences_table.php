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

        Schema::create('academic_experiences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('faculty_profile_id')->constrained()->cascadeOnDelete();
            $table->string('job_title', 180);
            $table->string('institution', 200);
            $table->string('department', 180)->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->boolean('is_current')->default(false);
            $table->text('description')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
            $table->index(['faculty_profile_id', 'sort_order', 'id'], 'experience_order_idx');
            $table->index(['faculty_profile_id', 'is_current', 'start_date'], 'experience_current_idx');
        });
    }

    public function down(): void
    {
        if (! $this->createdByLegacyMigration()) {
            Schema::dropIfExists('academic_experiences');
        }
    }

    private function createdByLegacyMigration(): bool
    {
        // Preserve tables owned by the original combined migration on existing installations.
        return Schema::hasTable('academic_experiences') && DB::table(config('database.migrations.table'))
            ->where('migration', '2026_12_10_050000_create_faculty_domain_tables')
            ->exists();
    }
};

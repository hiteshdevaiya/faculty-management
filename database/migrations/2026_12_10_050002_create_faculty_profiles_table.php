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

        Schema::create('faculty_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->unique()->constrained()->nullOnDelete();
            $table->foreignId('academic_area_id')->constrained()->restrictOnDelete();
            $table->string('name', 150);
            $table->string('sort_name', 150);
            $table->string('slug', 180)->unique();
            $table->string('designation', 150);
            $table->string('email', 191)->unique();
            $table->string('photo_alt', 180)->nullable();
            $table->text('brief_profile')->nullable();
            $table->boolean('is_active')->default(false);
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['is_active', 'sort_name', 'id'], 'faculty_public_order_idx');
            $table->index(['academic_area_id', 'is_active', 'sort_name', 'id'], 'faculty_area_public_idx');
            $table->index(['designation', 'is_active'], 'faculty_designation_idx');
            $table->index('deleted_at', 'faculty_deleted_idx');
        });
    }

    public function down(): void
    {
        if (! $this->createdByLegacyMigration()) {
            Schema::dropIfExists('faculty_profiles');
        }
    }

    private function createdByLegacyMigration(): bool
    {
        // Preserve tables owned by the original combined migration on existing installations.
        return Schema::hasTable('faculty_profiles') && DB::table(config('database.migrations.table'))
            ->where('migration', '2026_12_10_050000_create_faculty_domain_tables')
            ->exists();
    }
};

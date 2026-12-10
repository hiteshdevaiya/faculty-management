<?php

namespace App\Models;

use App\Enums\FacultyPhotoVariant;
use App\Enums\FacultyStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Image\Enums\Fit;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class FacultyProfile extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia, SoftDeletes;

    public const PHOTO_COLLECTION = 'profile-photo';

    public const PHOTO_DISK = 'private';

    protected $fillable = ['user_id', 'academic_area_id', 'name', 'sort_name', 'slug', 'designation', 'email', 'photo_alt', 'brief_profile', 'is_active', 'published_at'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean', 'published_at' => 'datetime'];
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection(self::PHOTO_COLLECTION)->useDisk(self::PHOTO_DISK);
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion(FacultyPhotoVariant::Thumbnail->value)->fit(Fit::Crop, 400, 400)->format('webp')->nonQueued();
        $this->addMediaConversion(FacultyPhotoVariant::Profile->value)->fit(Fit::Max, 900, 1100)->format('webp')->nonQueued();
    }

    public function currentPhoto(): ?Media
    {
        return $this->getMedia(self::PHOTO_COLLECTION)->sortByDesc('id')->first();
    }

    public function status(): FacultyStatus
    {
        return $this->trashed() ? FacultyStatus::Deleted : FacultyStatus::fromActive($this->is_active);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function academicArea(): BelongsTo
    {
        return $this->belongsTo(AcademicArea::class);
    }

    public function qualifications(): HasMany
    {
        return $this->hasMany(EducationalQualification::class)->orderBy('sort_order')->orderBy('id');
    }

    public function researchInterests(): HasMany
    {
        return $this->hasMany(ResearchInterest::class)->orderBy('sort_order')->orderBy('id');
    }

    public function experiences(): HasMany
    {
        return $this->hasMany(AcademicExperience::class)->orderByDesc('is_current')->orderBy('sort_order')->orderByDesc('start_date');
    }
}

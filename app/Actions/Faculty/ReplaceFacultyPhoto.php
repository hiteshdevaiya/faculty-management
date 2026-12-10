<?php

namespace App\Actions\Faculty;

use App\Models\FacultyProfile;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Throwable;

class ReplaceFacultyPhoto
{
    public function execute(FacultyProfile $profile, UploadedFile $photo): Media
    {
        $newMedia = null;
        try {
            return DB::transaction(function () use ($profile, $photo, &$newMedia) {
                $locked = FacultyProfile::query()->lockForUpdate()->findOrFail($profile->id);
                $oldMedia = $locked->currentPhoto();
                $newMedia = $locked->addMedia($photo)->usingFileName(str()->uuid().'.'.strtolower($photo->extension()))->toMediaCollection(FacultyProfile::PHOTO_COLLECTION, FacultyProfile::PHOTO_DISK);
                if ($oldMedia) {
                    DB::afterCommit(fn () => rescue(fn () => $oldMedia->delete(), report: true));
                }

                return $newMedia;
            });
        } catch (Throwable $exception) {
            if ($newMedia?->exists) {
                $newMedia->delete();
            }
            throw $exception;
        }
    }

    public function remove(FacultyProfile $profile): void
    {
        DB::transaction(function () use ($profile) {
            $locked = FacultyProfile::query()->lockForUpdate()->findOrFail($profile->id);
            $locked->clearMediaCollection(FacultyProfile::PHOTO_COLLECTION);
        });
    }
}

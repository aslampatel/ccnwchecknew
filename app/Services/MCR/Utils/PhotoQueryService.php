<?php

namespace App\Services\MCR\Utils;

use App\Models\PhotoUpload;
use App\Models\Record;
use App\Models\Vendor;
use Illuminate\Support\Collection;

class PhotoQueryService
{
    public function __construct()
    {
    }


    public function getPhotos(array $recordIds): Collection
    {
        $photoUploads = PhotoUpload::whereIn('photoable_id', $recordIds)
            ->where('photoable_type', Record::class)
            ->groupBy('photoable_id',  'photoable_type')
            ->orderByRaw('MAX(photo_uploads.taken_at) DESC')
            ->selectRaw('DISTINCT photo_uploads.photoable_id, photo_uploads.photoable_type, MAX(photo_uploads.taken_at) as max_taken_at')
            ->get();

        return $photoUploads;
    }
}

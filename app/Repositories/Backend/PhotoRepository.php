<?php

namespace App\Repositories\Backend;

use App\Exceptions\GeneralException;
use App\Models\Invoice;
use App\Models\PhotoUpload;
use App\Models\Record;
use App\Repositories\BaseRepository;
use Carbon\Carbon;
use DateTimeZone;
use DB;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;


class PhotoRepository extends BaseRepository
{

    /**
     * PhotoRepository constructor.
     *
     * @param  PhotoRepository  $model
     */
    public function __construct(PhotoUpload $model)
    {
        $this->model = $model;
    }

    /**
     * @param int    $paged
     * @param string $orderBy
     * @param string $sort
     *
     * @return mixed
     */
    public function getActivePaginated($paged = 25, $orderBy = 'created_at', $sort = 'desc'): LengthAwarePaginator
    {
        return $this->model
            ->orderBy($orderBy, $sort)
            ->paginate($paged);
    }

    /**
     * @param int    $paged
     * @param string $orderBy
     * @param string $sort
     *
     * @return LengthAwarePaginator
     */
    public function getDeletedPaginated($paged = 25, $orderBy = 'created_at', $sort = 'desc'): LengthAwarePaginator
    {
        return $this->model
            ->onlyTrashed()
            ->orderBy($orderBy, $sort)
            ->paginate($paged);
    }

    /**
     * @param array     $data
     * @param Record    $record
     *
     * @return Invoice
     * @throws \Exception
     * @throws \Throwable
     */
    public function create(array $data, Record $record)
    {
        return DB::transaction(function () use ($data, $record) {

            $photo = $record->photos()->create([
                'url' => $data['url'],
                'key' => $data['key'],
                'taken_at_ts' => $data['taken_at_ts'], // include the timezone offset
                'taken_at' => $data['taken_at'],
                'exif' => $data['exif'],
                'version' => $data['version'],
                'latitude' => $data['latitude'] ?? null,
                'longitude' => $data['longitude'] ?? null,
                'gps_coordinates' => $data['gps_coordinates'] ?? null,
            ]);

            if ($photo) {
                return $photo;
            }
            throw new GeneralException(__('backend_photo_uploads.exceptions.create_error'));
        });
    }


    /**
     * @param array     $images
     * @param Record    $record
     *
     * @return Invoice
     * @throws \Exception
     * @throws \Throwable
     */
    public function createMany(array $images, array $exifs, array $gpsCoordinates = [], Record $record)
    {
        return DB::transaction(function () use ($images, $exifs, $gpsCoordinates, $record) {

            $imageCollection = collect();
            foreach ($images as $index => $image) {
                $fileName = 'public/record/' . $record->id . '/img_' . $index . '_' . Carbon::now()->toIso8601String() . '.jpg';
                $img = Image::make($image)
                    ->orientate()
                    ->encode('jpg', 80)
                    ->resize(600, null, function ($constraint) {
                        $constraint->aspectRatio();
                    })->stream();

                $path = Storage::put($fileName, $img->__toString(), 'public');

                // collect the url, filename, and index 
                $imageCollection->push([
                    'index' => $index,
                    'filename' => $fileName,
                    'url' => Storage::url($fileName),
                ]);
            }

            $record->img_urls = serialize($imageCollection->pluck('url')->values()->toArray());
            $record->save();

            foreach ($exifs as $index => $exif) {
                // store photo into photo upload collection
                // there is DateTimeOriginal and FileDateTime
                // use DateTimeOriginal --> returns date time string
                // UndefinedTag:0x9011 --> string of timezone offset
                // $exif = Image::make($file)->exif();
                $image = $imageCollection[$index];

                if (!is_array($exif)) {
                    // 
                    $exif = json_decode($exif);
                }

                \Log::debug('exif: =======================');
                \Log::debug(json_encode($exif));

                $timezoneOffset = $exif->OffsetTimeOriginal ?? null;
                $dtOriginal = $exif->DateTimeOriginal; // must exits in new api data
                $dtOriginalTz = null;

                if ($timezoneOffset) {
                    $tz = new DateTimeZone($timezoneOffset);
                    $dtOriginalTz = Carbon::parse($dtOriginal)->setTimezone($tz);
                }

                // process gps coordinate
                if (!empty($gpsCoordinates) && isset($gpsCoordinates[$index])) {
                    $gpsCoordinates[$index] = json_decode($gpsCoordinates[$index], true);
                }

                $this->create([
                    'url' => $image['url'],
                    'key' => $image['filename'],
                    'taken_at_ts' => isset($dtOriginalTz) ? $dtOriginalTz->timestamp : (isset($exif->FileDateTime) ? $exif->FileDateTime : null), // include the timezone offset
                    'taken_at' => Carbon::parse($dtOriginal), // need to pass through carbon since ios format is Y:m:d
                    'exif' => json_encode($exif),
                    'version' => 2, // remember add this,
                    'latitude' => isset($gpsCoordinates[$index]) ? $gpsCoordinates[$index]['latitude'] : null,
                    'longitude' => isset($gpsCoordinates[$index]) ? $gpsCoordinates[$index]['longitude'] : null,
                    'gps_coordinates' => isset($gpsCoordinates[$index]) ? json_encode($gpsCoordinates[$index]) : null,
                ], $record);
            }
        });
    }


    /**
     * @param PhotoUpload  $photoUpload
     * @param array     $data
     *
     * @return PhotoUpload
     * @throws GeneralException
     * @throws \Exception
     * @throws \Throwable
     */
    public function update(PhotoUpload $photoUpload, array $data): PhotoUpload
    {
        return DB::transaction(function () use ($photoUpload, $data) {
            if ($photoUpload->update($data)) {


                return $photoUpload;
            }

            throw new GeneralException(__('backend_photo_uploads.exceptions.update_error'));
        });
    }

    /**
     * @param PhotoUpload  $photoUpload
     *
     * @return PhotoUpload
     * @throws GeneralException
     * @throws \Exception
     * @throws \Throwable
     */
    public function forceDelete(PhotoUpload $photoUpload): PhotoUpload
    {
        if (is_null($photoUpload->deleted_at)) {
            throw new GeneralException(__('backend_photo_uploads.exceptions.delete_first'));
        }

        return DB::transaction(function () use ($photoUpload) {
            if ($photoUpload->forceDelete()) {
                return $photoUpload;
            }

            throw new GeneralException(__('backend_photo_uploads.exceptions.delete_error'));
        });
    }

    /**
     * Restore the specified soft deleted resource.
     *
     * @param PhotoUpload  $photoUpload
     *
     * @return Invoice
     * @throws GeneralException
     */
    public function restore(PhotoUpload $photoUpload): PhotoUpload
    {
        if (is_null($photoUpload->deleted_at)) {
            throw new GeneralException(__('backend_photo_uploads.exceptions.cant_restore'));
        }

        if ($photoUpload->restore()) {
            return $photoUpload;
        }

        throw new GeneralException(__('backend_photo_uploads.exceptions.restore_error'));
    }
}

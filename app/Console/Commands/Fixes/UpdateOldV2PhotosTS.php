<?php

namespace App\Console\Commands\Fixes;

use App\Models\PhotoUpload;
use Carbon\Carbon;
use Illuminate\Console\Command;

class UpdateOldV2PhotosTS extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'update:v2:ts:photos';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update all v2 photos';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        //
        $photos = PhotoUpload::where('version', 2)
            ->whereDate('created_at', '>=', '2020-11-13')
            ->whereDate('created_at', '<=', '2020-11-20')
            ->whereNotNull('exif')
            ->get();


        foreach ($photos as $photo) {
            $this->info('photo ' . $photo->id);

            $exif = json_decode($photo->exif);
            $this->info('exif make: ' . $exif->Make);
            $this->info('exif datetime original: ' . $exif->DateTimeOriginal);

            if (Carbon::parse($photo->taken_at)->format('Y-m-d H:i:s') != Carbon::parse($exif->DateTimeOriginal)->format('Y-m-d H:i:s')) {
                $this->info('photo taken at is not the same');
                $photo->update(['taken_at' => Carbon::parse($exif->DateTimeOriginal)]);
            }
        }
    }
}

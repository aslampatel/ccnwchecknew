<?php

namespace App\Http\Controllers\Admin\Vendor;

use App\Http\Controllers\Controller;
use App\Jobs\CsvScheduleJob;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Storage;

class CsvController extends Controller
{
    public function __construct()
    { }


    public function index(Request $request, Vendor $vendor)
    {
        $user = auth()->user();

        // need to pass the user
        $filename = uniqid('schedule_');
        dispatch(new CsvScheduleJob($vendor, $filename));

        return response()->download(storage_path("schedules/{$filename}.xlsx"));
    }
}

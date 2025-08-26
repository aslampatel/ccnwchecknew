<?php

namespace App\Services\Vendor;

use App\Models\Job;
use App\Models\Vendor;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Console\Command;
use Log;

class VendorRate
{
    protected $vendor;

    protected $date;

    public function __construct(Vendor $vendor, Carbon $date)
    {
        $this->vendor = $vendor;
        $this->date = $date;
    }

    public function setCount()
    {
        $jobCounts = $this->vendor->jobs()->where('status', Job::ACTIVE)->groupBy('name')->select('name', DB::raw('count(*) as job_count'))->get();

        $count = $jobCounts->count();
        \Log::debug("Count");
        \Log::debug($count);
        $vendorRate = self::rule($count);

        // remove first for the date
        $this->vendor->chargeRates()->whereDate('start_date', $this->date->copy()->startOfMonth())->delete();

        // create new charge rate
        $this->vendor->chargeRates()->create([
            'rate' => $vendorRate ?? 0,
            'start_date' => $this->date->copy()->startOfMonth(),
            'count' => $count,
            'rate_plus' => $this->vendor->rate_plus ?? 0
        ]);
    }

    public static function rule(int $count): float
    {
        /**
         * 1 Job = 95% • 
         * 2-5 Jobs = 85% • 
         * 6-10 Jobs = 75% • 
         * 11-25 Jobs = 70% • 
         * 26-50 Jobs = 65% • 
         * 51-75 Jobs = 60% • 
         * 76-100 Jobs = 57.5% • 
         * 101-125 Jobs = 55% •
         * 126+ jobs =52.5 % 
         */

        if ($count == 1) return 95;
        elseif ($count >= 2 && $count <= 5) return 85;
        elseif ($count >= 6 && $count <= 10) return 75;
        elseif ($count >= 11 && $count <= 25) return 70;
        elseif ($count >= 26 && $count <= 50) return 65;
        elseif ($count >= 51 && $count <= 75) return 60;
        elseif ($count >= 76 && $count <= 100) return 57.5;
        elseif ($count >= 101 && $count <= 125) return 55;
        elseif ($count >= 126) return 52.5;
        else return 0;
    }
}

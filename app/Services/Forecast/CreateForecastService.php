<?php

namespace App\Services\Forecast;

use App\Models\Forecast;
use App\Models\Vendor;
use Carbon\Carbon;

class CreateForecastService
{
    private $vendor;

    public function __construct(Vendor $vendor)
    {
        $this->vendor = $vendor;
    }

    public function create(Carbon $date)
    {
        $jobsDoneService = (new JobsDone($this->vendor));
        $forecastService = new ForecastJobService($this->vendor);

        //  echo "test";
        //  echo $jobsDoneService->countJobsDone();
        //  echo $forecastService->getForecastedTotal();
        // create new forecast
       /*  Forecast::create([
            'vendor_id' => $this->vendor->id,
            'actual_total' => $jobsDoneService->countJobsDone(),
            'forecasted_total' => $forecastService->getForecastedTotal(),
            'date' => $date
        ]); */
        Forecast::updateOrCreate([
            'vendor_id' => $this->vendor->id,
            'date'      => $date,
            'deleted_at'=> NULL
        ],[
            'vendor_id'         => $this->vendor->id,
            'actual_total'      => $jobsDoneService->countJobsDone(),
            'forecasted_total'  => $forecastService->getForecastedTotal(),
            'date'              => $date
        ]);
    }
}

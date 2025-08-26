<?php

namespace App\Http\Controllers\Vendor\v1\Forecast;

use DB;
use Carbon\Carbon;
use App\Http\Controllers\Controller;
use App\Models\Vendor;
use App\Models\MonthlyAggregatedForecast;
use App\Services\Forecast\Vendor\Spreadsheet\ExportForecastService;
use App\Http\Requests\Vendor\Forecast\ManageForecastRequest;
use Yajra\DataTables\Facades\DataTables;

class ForecastController extends Controller 
{


    public function index(ManageForecastRequest $request, Vendor $vendor)
    {
        $monthlyAggregatedForecasts = MonthlyAggregatedForecast::where('vendor_id', $vendor->id)
            ->whereNull('deleted_at')
            ->whereDate('filterable_month_date', '>=', '2021-03-01')
            ->groupBy('filterable_month_date', 'vendor_id')
            ->orderBy('date', 'desc')
            ->select(DB::raw('vendor_id , filterable_month_date, MAX(date) as date'));

        return DataTables::of($monthlyAggregatedForecasts)->toJson();
    }


    public function show(ManageForecastRequest $request, Vendor $vendor, string $period) 
    {
        $service = new ExportForecastService($vendor, Carbon::parse($period));
        return $service->export()->download('csv');
    }

}
<?php

namespace App\Http\Controllers\Admin\v2\Vendor\Forecast;

use App\Http\Controllers\Controller;
use App\Models\MonthlyAggregatedForecast;
use App\Models\Vendor;
use App\Services\Forecast\Spreadsheet\ExportForecastService;
use Carbon\Carbon;
use DB;
use Yajra\DataTables\Facades\DataTables;
use App\Http\Requests\v2\ForecastExport\ManageForecastExportRequest;

class ForecastExportController extends Controller
{
    //

    public function index(ManageForecastExportRequest $request, Vendor $vendor)
    {
        $monthlyAggregatedForecasts = MonthlyAggregatedForecast::where('vendor_id', $vendor->id)
            ->whereNull('deleted_at')
            ->whereDate('filterable_month_date', '>=', '2021-03-01')
            ->groupBy('filterable_month_date', 'vendor_id')
            ->orderBy('date', 'desc')
            ->select(DB::raw('vendor_id , filterable_month_date, MAX(date) as date'));

        return DataTables::of($monthlyAggregatedForecasts)->toJson();
    }


    public function show(ManageForecastExportRequest $request, Vendor $vendor, string $period)
    {
        $service = new ExportForecastService($vendor, Carbon::parse($period));
        return $service->export()->download('csv');
    }
}

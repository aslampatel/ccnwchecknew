<?php

namespace App\Http\Controllers\Admin\v2\Dashboard;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\ChargeRate;
use App\Models\ChargeRateValue;
use App\Models\Vendor;
use App\Services\Dashboard\MonthlyForecast;
use Carbon\Carbon;
use Yajra\DataTables\DataTables;

class DashboardController extends Controller
{
    //

    public function __construct()
    {
    }


    public function monthlyForecast(Request $request, Vendor $vendor)
    {
        $monthlyForecast = new MonthlyForecast($vendor);
        $total = $monthlyForecast->getForecast();
        $nextMonthTotal = $monthlyForecast->getNextMonthForecast();
        return response()->json(['monthly_forecast' => round($total, 2), 'next_month_forecast' => round($nextMonthTotal, 2)]);
    }


    public function previousMonthJobs(Request $request, Vendor $vendor)
    {
        /*
         fix for june
          $records = Record::whereHas('job', function ($q) use ($vendor) {
            $q->where('vendor_id', $vendor->id)->has('vendor');
          })->join('jobs', 'jobs.id', '=', 'records.job_id')
            ->whereIn('records.status', ['complete', 'uploaded'])
            ->whereDate('due_date','<', Carbon::today()->startOfMonth())
          ->select( DB::raw('SUM(records.price) as total_price'), DB::raw("DATE_FORMAT(records.due_date, '%Y-%m-01') as start_date"))
            //  ->whereDate('start_date', '<', Carbon::today()->startOfMonth())
            ->groupBy('start_date');
        */

        // the correct one
        $records = ChargeRateValue::where('vendor_id', $vendor->id);

        // $records = Record::whereHas('job', function ($q) use ($vendor) {
        //     $q->where('vendor_id', $vendor->id)->has('vendor');
        // })->join('jobs', 'jobs.id', '=', 'records.job_id')->join('charge_rates', function ($join) {
        //     $join->on('charge_rates.vendor_id', '=', 'jobs.vendor_id');
        //     $join->on('charge_rates.start_date', '=', DB::raw("DATE_FORMAT(records.due_date, '%Y-%m-01')"));
        // })->whereNull('charge_rates.deleted_at')
        //     ->select('charge_rates.start_date', DB::raw('SUM(records.price * (charge_rates.rate/100)) as total_weighted_price'))
        //     ->whereDate('start_date', '<', Carbon::today()->startOfMonth())
        //     ->groupBy('start_date');

        return DataTables::of($records->orderBy('date', 'asc'))
            ->addColumn('month', function ($record) {
                return Carbon::parse($record->date)->format('M Y');
            })->addColumn('count', function ($record) use ($vendor) {
                return ChargeRate::where('vendor_id', $vendor->id)->whereDate('start_date', $record->date)->first()->count ?? null;
            })->addColumn('inc_gst_price', function ($record) {

                // june fix
                // $rate = !$vendor->use_fixed_rate ? ChargeRate::where('vendor_id', $vendor->id)->whereDate('start_date', $record->start_date)->first()->rate : $vendor->fixed_rate;
                // $tax  = $vendor->company->tax / 100;
                // $rateTotal = $record->total_weighted_price * (1 + ($vendor->gst ? $tax : 0));
                return round($record->value, 2);
            })
            ->toJson();
    }
}

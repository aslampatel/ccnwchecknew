<?php

namespace App\Services\MCR;

use App\Models\ChargeRate;
use App\Models\Vendor;
use Carbon\Carbon;
use Yajra\DataTables\Facades\DataTables;

class MCRService
{
    private $vendor;

    public function __construct(Vendor $vendor)
    {
        $this->vendor = $vendor;
    }


    public function getDatatables()
    {
        return DataTables::of($this->vendor->chargeRateValues()->orderBy('date', 'desc'))
            ->addColumn('month', function ($record) {
                return Carbon::parse($record->date)->format('M Y');
            })->addColumn('count', function ($record) {
                return ChargeRate::where('vendor_id', $this->vendor->id)->whereDate('start_date', $record->date)->first()->count ?? null;
            })->addColumn('inc_gst_price', function ($record) {
                return round($record->value, 2);
            })
            ->toJson();
    }
}

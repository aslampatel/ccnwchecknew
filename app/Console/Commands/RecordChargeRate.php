<?php

namespace App\Console\Commands;

use App\Models\ChargeRate;
use App\Models\ChargeRateValue;
use App\Models\Record;
use App\Models\Vendor;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Log;

class RecordChargeRate extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'record:charge_rate';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Record Charge Rate';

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
        
        foreach (Vendor::get() as $vendor) {


            
            $this->info("Vendor: {$vendor->id}");
            // if($vendor->id == 123){
                // use when creating last month record    
                $this->startDate = Carbon::today()->subMonth()->startOfMonth();
                $this->endDate   = Carbon::today()->subMonth()->endOfMonth();
                // create current month record
                // $this->startDate = Carbon::today()->startOfMonth();
                // $this->endDate   = Carbon::today()->addMonth()->startOfMonth();
                //
                // $this->info( $this->startDate);
                // $this->info( $this->endDate);
                // die;
                $records = Record::where('vendor_id', $vendor->id)
                    ->whereIn('status', ['complete', 'uploaded', 'missed'])                    
                    ->whereDate('due_date', '>=', $this->startDate)
                    ->whereDate('due_date', '<', $this->endDate)
                    ->select('*', DB::raw("DATE_FORMAT(records.due_date, '%Y-%m-01') AS start_date"))
                    ->get();
                // $this->info(Carbon::today()->subMonth()->startOfMonth());
                // $this->info(Carbon::today()->subMonth()->endOfMonth());
                // exit;
                // die;
                $tax  = $vendor->company->tax / 100;
                foreach ($records->groupBy('start_date') as $key => $recordGroup) {
                    
                    $taxes = 0;
                    $subTotal = 0;
                    foreach ($recordGroup as $record) {
                        // need to build case for missed job
                        $vendorChargeRate =  ChargeRate::where('vendor_id', $vendor->id)->whereDate('start_date', $record->start_date)->first();
                       
                        $rate = !$vendor->use_fixed_rate ? ($vendorChargeRate ? $vendorChargeRate->rate : 0) : $vendor->fixed_rate;
                       
                        $allRate = $rate + ($vendorChargeRate ? $vendorChargeRate->rate_plus : 0);
                        
                        if ($record->status == 'Missed') {
                            $subTotal += 0;
                            // if ($record->job->use_fixed_price) {
                            //     $subTotal -= $record->job->fixed_price < 0 ? ($record->job->fixed_price * -1) : $record->job->fixed_price;
                            // } else {
                            //     $subTotal -= $record->price < 0 ? ($record->price * -1) : $record->price;
                            // }
                        } else {
                            // value added tax
                            // $ratePrice = $record->price * ($rate / 100);
                            if (!$record->job->use_fixed_price) {
                               
                                $ratePrice = $record->price * ($allRate  / 100);
                                
                            } else {
                                $ratePrice = $record->job->fixed_price;
                            }

                            $subTotal += $ratePrice;
                           
                            $taxes += $ratePrice *  ($vendor->gst ? $tax : 0); // apply tax
                        }
                    }
                    $this->info("value: {$subTotal}");
                    ChargeRateValue::create([
                        'vendor_id' => $vendor->id,
                        'value' => $taxes + $subTotal,
                        'charge_rate_id' => !$vendor->use_fixed_rate ? ChargeRate::where('vendor_id', $vendor->id)->whereDate('start_date', $key)->first()->id ?? null : null,
                        'date' => $key
                    ]);
                }
            //  }
            // }
         
        }
        
    }
}

<!doctype html>
<html lang="{{ app()->getLocale() }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <!-- protection for iframe -->
        <meta name='viewport' content='width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0'/>

        <style>
            @media print
            {
                #invoice-total-table {
                    page-break-inside: avoid;
                }
            }
        </style>
    </head>

<body>
<div class="p-vendor-invoice" style="width: 700px; margin: 0 auto; font-family: 'Source Sans Pro', sans-serif;"><!-- display: flex; flex-direction: column; -->

    <div class="p-vendor-head row" style=""><!-- display: flex; justify-content: space-between; height: 185px; clear: both; -->
        <h1 style=" font-family: 'Source Sans Pro', sans-serif; font-size: 30px; line-height: 40px; margin-top: 10px; float: left;">Tax Invoice</h1>
        @if (isset($image))
            <img src="data:image;base64,{{ $image }}" style="max-width: 350px; height: 140px; float: right;"><!-- old styles, max-width: 440px; height: 185px; -->
        @else
            <img src="https://captya-bucket.s3-ap-southeast-2.amazonaws.com/ccnw.logo.png" style="max-width: 350px; height: 140px; float: right;"><!-- old styles, max-width: 440px; height: 185px; -->

        @endif
    </div>

    <div class="p-invoice-address row" style="width: 100%; clear: both;"><!-- style="display: flex; justify-content: space-between;" -->
        <div style="margin-bottom: 5px;">
            <p><strong>To</strong></p>
        </div>
        <table style="width: 100%; margin-top: 20px;">
            <tbody style="width: 100%;">
                <tr>
                    <td style="width: 50%; font-size: 12px; padding-left: 50px">{{ $invoice_service->invoiceDestination()->name }}</td>
                    <td style="width: 50%; text-align: right; font-size: 12px;">{{ $invoice->client->company->name }}</td>
                </tr>
                <tr>
                    <td style="width: 50%; font-size: 12px; padding-left: 50px">{{ $invoice_service->invoiceDestination()->address->address_line_1 }}</td>
                    @if (isset($invoice->client->company->address->address_line_1))
                        <td style="width: 50%; text-align: right; font-size: 12px;">{{ $invoice->client->company->address->address_line_1 }}</td>
                    @else
                        <td style="width: 50%; text-align: right; font-size: 12px;">No Address</td>
                    @endif
                </tr>
                <tr>
                    @if(!empty($invoice_service->invoiceDestination()->address->address_line_2 ))
                        <td style="width: 50%; font-size: 12px; padding-left: 50px">{{ $invoice_service->invoiceDestination()->address->address_line_2 }}</td>
                    @else
                        <td style="width: 50%; font-size: 12px; padding-left: 50px">{{ $invoice_service->invoiceDestination()->address->suburb }}</td>
                    @endif
                    @if (isset($invoice->client->company->address->suburb))
                        <td style="width: 50%; text-align: right; font-size: 12px;">
                            {{-- {{ $invoice->client->company->address->suburb }}  --}}
                             @if (isset($invoice->client->company->address->suburb)) 
                                {{ $invoice->client->company->address->suburb }} 
                             @endif
                             @if (isset($invoice->client->company->address->state))  
                                {{ $invoice->client->company->address->state }} 
                             @endif
                             @if (isset($invoice->client->company->address->postcode))  
                                {{ $invoice->client->company->address->postcode }} 
                             @endif


                        </td>
                    @else
                        <td style="width: 50%; text-align: right; font-size: 12px;">No Address Line 1</td>
                    @endif
                </tr>
                <tr>
                    @if(!empty($invoice_service->invoiceDestination()->address->address_line_2 ))
                        <td style="width: 50%; font-size: 12px; padding-left: 50px">{{ $invoice_service->invoiceDestination()->address->suburb }}</td>
                    @else
                        <td style="width: 50%; font-size: 12px; padding-left: 50px">{{ $invoice_service->invoiceDestination()->address->state }}</td>
                    @endif

                    @if (isset($invoice->client->company->address->country))
                        <td style="width: 50%; text-align: right; font-size: 12px;">{{ $invoice->client->company->address->country }}</td> 
                    @endif
                </tr>
                <tr>
                    @if(!empty($invoice_service->invoiceDestination()->address->address_line_2 ))
                        <td style="width: 50%; font-size: 12px; padding-left: 50px">{{ $invoice_service->invoiceDestination()->address->state }}</td>
                    @else
                        <td style="width: 50%; font-size: 12px; padding-left: 50px">{{ $invoice_service->invoiceDestination()->address->postcode }}</td>
                    @endif
                    @if (isset($invoice->client->company->phone))
                        <td style="width: 50%; text-align: right; font-size: 12px;">{{ $invoice->client->company->phone }}</td>
                    @else
                        <td style="width: 50%; text-align: right; font-size: 12px;">No Phone Number</td>
                    @endif
                </tr>

                <tr>
                    @if(!empty($invoice_service->invoiceDestination()->address->address_line_2 ))
                        <td style="width: 50%; font-size: 12px; padding-left: 50px">{{ $invoice_service->invoiceDestination()->address->postcode }}</td>
                    @else
                        <td style="width: 50%; font-size: 12px; padding-left: 50px"></td>
                    @endif

                    @if (isset($invoice->client->company->fax))
                        <td style="width: 50%; text-align: right; font-size: 12px;">{{ $invoice->client->company->fax }}</td>
                    @else
                        <td style="width: 50%; text-align: right; font-size: 12px;"></td>
                    @endif
                </tr>

                <tr>
                    @if (isset($invoice->client->company->contact_email))
                        <td style="width: 100%; text-align: right; font-size: 12px;" colspan="2">{{ $invoice->client->company->contact_email }}</td>
                    @else
                        <td style="width: 100%; text-align: right; font-size: 12px;" colspan="2">No Contact Email</td>
                    @endif
                </tr>
                <tr>
                    @if (isset($invoice->client->company->website))
                        <td style="width: 100%; text-align: right; font-size: 12px;" colspan="2">{{ $invoice->client->company->website }}</td>
                    @else
                        <td style="width: 100%; text-align: right; font-size: 12px;" colspan="2">No Website</td>
                    @endif

                </tr>
            </tbody>
        </table>

    </div>


    <div class="p-invoice-address-sub row" style="width: 100%;">
        <table style="width: 40%; float: right;">
            <tbody style="width: 100%;">
                <tr>
                    <td style="width: 50%;">
                        <p style="margin-bottom: 0; margin-top: 25px; font-size: 12px;"><strong>Date</strong></p>
                    </td>
                    <td style="width: 50%; text-align: right;">
                        <p style="margin-bottom: 0; margin-top: 25px; font-size: 12px;">{{ Carbon\Carbon::parse($invoice->created_date)->format('d/m/Y') }}</p>
                    </td>
                </tr>
                <tr>
                    <td style="width: 50%;">
                        <p style="margin-bottom: 0; margin-top: 0; font-size: 12px;"><strong>Tax Invoice Ref</strong></p>
                    </td>
                    <td style="width: 50%; text-align: right;">
                        <p style="margin-bottom: 0; margin-top: 0; font-size: 12px;">{{ $invoice->id }}</p>
                    </td>
                </tr>
                <tr>
                    <td style="width: 50%;">
                        <p style="margin-bottom: 0; margin-top: 0; font-size: 12px;"><strong>{{$invoice->client->company->id==1 ? 'ABN' : 'NZBN'}}</strong></p>
                    </td>
                    <td style="width: 50%; text-align: right;">
                        <p style="margin-bottom: 0; margin-top: 0; font-size: 12px;">{{ $invoice->client->company->abn }}</p>
                    </td>
                </tr>
                @if($invoice->client->company->id == 2)
                <tr>
                    <td style="width: 50%;">
                        <p style="margin-bottom: 0; margin-top: 0; font-size: 12px;"><strong>NZGST</strong></p>
                    </td>
                    <td style="width: 50%; text-align: right;">
                        <p style="margin-bottom: 0; margin-top: 0; font-size: 12px;">121-579-251</p>
                    </td>
                </tr>
                @endif
            </tbody>
        </table>
    </div>


    <div class="p-invoice-details row" style="clear: both;">
        <h2 style="font-size: 18px;">Invoice Summary</h2>

        <table style="width: 100%;">
            <thead style="border-bottom: 2px solid #000; border-top: 2px solid #000;">
                <tr>
                    <td style="width: 17.5%;">
                        <p style="margin-top: 0px; margin-bottom: 0px; font-size: 12px; padding-top: 5px;"><strong>Job ID, Job Name</strong></p>
                    </td>
                    <td style="width: 12.5%;">
                        <p style="margin-top: 0px; margin-bottom: 0px; font-size: 12px; padding-top: 5px;"><strong>Proof of Works</strong></p>
                    </td>
                    <td style="width: 10%;">
                        <p style="margin-top: 0px; margin-bottom: 0px; font-size: 12px; padding-top: 5px;"><strong>Store Code</strong></p>
                    </td>
                    <td style="width: 15%;">
                        <p style="margin-top: 0px; margin-bottom: 0px; font-size: 12px; padding-top: 5px;"><strong>Date of work</strong></p>
                    </td>
                    <td style="width: 20%;">
                        <p style="margin-top: 0px; margin-bottom: 0px; font-size: 12px; padding-top: 5px;"><strong>Type/Notes</strong></p>
                    </td>
                    <td style="width: 10%;">
                        <p style="margin-top: 0px; margin-bottom: 0px; font-size: 12px; padding-top: 5px; text-align: right"><strong>exGST</strong></p>
                    </td>
                    <td style="width: 5%;">
                        <p style="margin-top: 0px; margin-bottom: 0px; font-size: 12px; padding-top: 5px; text-align: right;"><strong>GST</strong></p>
                    </td>
                    <td style="width: 10%;">
                        <p style="margin-top: 0px; margin-bottom: 0px; font-size: 12px; padding-top: 5px; text-align: right;"><strong>Price</strong></p>
                    </td>
                </tr>
            </thead>

            <tbody>
                <?php $sum_tot_ex_gst = 0 ?>
                <?php $sum_tot_gst = 0 ?>
                <?php $sum_inv_total = 0 ?>

                {{-- store group --}}
                
                @forelse($invoice->invoiceJobRecords()->join('jobs', 'jobs.id', '=', 'invoice_job_records.job_id')
                        ->groupBy(['jobs.store_name', 'jobs.location_name'])
                        ->orderBy('jobs.store_name', 'asc')
                        ->orderBy('jobs.location_name', 'asc')
                        ->select('jobs.store_name', 'jobs.location_name')
                        ->get() as $pairs)

                    {{-- location group --}}
                    {{-- @foreach ($invoice->invoiceJobRecords()->join('jobs', 'jobs.id', '=', 'job_id')
                        ->where('jobs.store_name' , $storeNames->store_name)
                        ->orderBy('jobs.location_name', 'asc')
                        ->groupBy('jobs.location_name')
                        ->select('jobs.location_name')
                        ->get() as $key => $locationNames) --}}
                        
                        <?php
                            $sum_group_ex_gst = 0;
                            $sum_group_gst = 0;
                            $sum_group_total = 0;
                            $invoiceJobRecords = $invoice->invoiceJobRecords()
                                ->whereHas('job', function ($q) use($pairs) { 
                                    $q->where('store_name', $pairs->store_name)
                                        ->where('location_name', $pairs->location_name);
                                })
                                ->leftJoin('records', 'records.id' ,'=' ,'invoice_job_records.record_id')
                                ->with(['job.round', 'record.photos'])
                                ->orderBy('records.due_date', 'asc')
                                ->get();

                            $invoiceJobRecords = $invoiceJobRecords->map(function ($ijr) {
                                $dts = null;
                                if ($ijr->record && $ijr->record->photos()->count() > 0) {
                                    $dts = \Carbon\Carbon::parse($ijr->record->photos()->latest()->first()->taken_at)->timestamp;
                                } elseif ($ijr->record) {
                                    $dts = \Carbon\Carbon::parse($ijr->record->due_date)->timestamp;
                                }

                                $ijr->processed_date_time = $dts;
                                return $ijr;
                            })->sortBy('processed_date_time');
                        ?>
                    
                        @foreach ($invoiceJobRecords as $invoiceJobRecord)
                            <tr>
                                <td style="width: 17.5%;">
                                    @if (isset($invoiceJobRecord->job))
                                        <p style="margin-top: 5px; margin-bottom: 5px; font-size: 12px;">
                                            {{ $invoiceJobRecord->job->id }}
                                            - {{ $invoiceJobRecord->job->name }}
                                        </p>
                                    @else 
                                        <p style="margin-top: 5px; margin-bottom: 5px; font-size: 12px;">
                                            {{ $invoice->client->name }}
                                        </p>
                                    @endif
                                </td>
                                <td style="width: 12.5%">
                                    {{-- add link to proof --}}
                                    @if($invoiceJobRecord->record && $invoiceJobRecord->record->photos()->first())
                                        {{-- if photo exists  --}}
                                        @foreach($invoiceJobRecord->record->photos as $index => $photo)
                                            
                                            <p style="margin-bottom: 2px;">
                                                <a href="{{\URL::route('admin.job.record.proof_of_work', ['record' => $invoiceJobRecord->record, 'referrer' => $index])}}">
                                                    <small>
                                                        Proof {{$index + 1 }}
                                                    </small>
                                                </a>
                                            </p>
                                        @endforeach
                                    @endif
                                </td>
                                <td style="width: 10%;">
                                    <p style="margin-top: 5px; margin-bottom: 5px; font-size: 12px;">{{ isset($invoiceJobRecord->job) ? $invoiceJobRecord->job->store_code : 'N/A' }}</p>
                                </td>
                                <td style="width: 15%;">
                                    <p style="margin-top: 5px; margin-bottom: 5px; font-size: 12px;">
                                    @if($invoiceJobRecord->record->latest_taken_at)
                                        {{ \Carbon\Carbon::parse($invoiceJobRecord->record->latest_taken_at)->format('d/m/Y') }}
                                    @else
                                        {{ \Carbon\Carbon::parse($invoiceJobRecord->record->due_date)->format('d/m/Y') }}
                                    @endif
                                    </p>
                                </td>
                                <td style="width: 20%;">
                                    @if(isset($invoiceJobRecord->job))
                                        <p style="margin-top: 5px; margin-bottom: 5px; font-size: 12px;">
                                            {{-- <a href="{{\URL::route('admin.job.record.proof_of_work', ['record' => $invoiceJobRecord->record_id ] )}}"> --}}
                                                {{ $invoiceJobRecord->job->type }}
                                            {{-- </a> --}}
                                        </p>
                                    @else
                                        <p style="margin-top: 5px; margin-bottom: 5px; font-size: 12px;">No Type</p>
                                    @endif
                                </td>
                                <td style="width: 10%;">
                                    <p style="margin-top: 5px; margin-bottom: 5px; font-size: 12px; text-align: right">{{ number_format($invoiceJobRecord->subtotal, 2) }}</p>
                                </td>
                                <td style="width: 5%;">
                                    <p style="margin-top: 5px; margin-bottom: 5px; font-size: 12px; text-align: right">{{ number_format($invoiceJobRecord->subtotal * $tax, 2) }}</p>
                                </td>
                                <td style="width: 10%;">
                                    <p style="margin-top: 5px; margin-bottom: 5px; font-size: 12px; text-align: right;">{{  number_format($invoiceJobRecord->subtotal + ($invoiceJobRecord->subtotal * $tax), 2) }}</p>
                                </td>
                            </tr>
                        
                            <?php $sum_tot_ex_gst += $invoiceJobRecord->subtotal ?>
                            <?php $sum_tot_gst += ($invoiceJobRecord->subtotal * $tax) ?>

                            <?php $sum_group_ex_gst += $invoiceJobRecord->subtotal ?>
                            <?php $sum_group_gst += ($invoiceJobRecord->subtotal * $tax) ?>
                    
                    
                        @endforeach
                    <tr>
                        <td colspan="5">
                            <p style="margin-top: 5px; margin-bottom: 5px; font-size: 12px; text-align: right;">Subtotal</p>
                        </td>
                        <td style="width: 10%; border-top: 1px solid;">
                            <p style="margin-top: 5px; margin-bottom: 5px; font-size: 12px; text-align: right;">{{  number_format($sum_group_ex_gst, 2, '.', '') }}</p>
                        </td>
                        <td style="width: 5%; border-top: 1px solid;">
                            <p style="margin-top: 5px; margin-bottom: 5px; font-size: 12px; text-align: right;">{{  number_format($sum_group_gst, 2, '.', '') }}</p>
                        </td>
                        <td style="width: 10%; border-top: 1px solid;">
                            <p style="margin-top: 5px; margin-bottom: 5px; font-size: 12px; text-align: right;">{{  number_format($sum_group_ex_gst + $sum_group_gst, 2, '.', '') }}</p>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="8">
                            <hr>
                        </td> 
                    </tr>
                    {{-- @endforeach --}}
                @empty
                <tr>
                    <td>
                        <p>You have no invoices yet!</p>
                    </td>
                </tr>
                
                @endforelse
                
                <tr>
                    <td style="width: 17.5%; font-size: 12px;"></td>
                    <td style="font-size: 12px; text-align: right; padding-right: 10px;" colspan="4">Subtotal</td>
                    <td style="width: 10%; font-size: 12px; text-align: right"><strong>{{ number_format($sum_tot_ex_gst, 2, '.', '') }}</strong></td>
                    <td style="width: 5%; font-size: 12px; text-align: right"><strong>{{ number_format($sum_tot_gst, 2, '.', '') }}</strong></td>
                    <td style="width: 10%; font-size: 12px; text-align: right;"><strong>{{ number_format($sum_tot_ex_gst + $sum_tot_gst, 2, '.', '') }}</strong></td>
                </tr>
            </tbody>
        </table>

    </div>
    <div class="p-invoice-totals" style="width: 100%; clear: both; margin-top: 30px; border-top: 2px solid #000;"><!-- display: flex; -->
        <div style="width: 100%;">
            <table style="float: right; width: 40%;" id="invoice-total-table">
                <tr>
                    <td>
                        <p style="font-size: 14px; margin-right: 10px; margin-bottom: 5px; margin-top:5px;"><strong>Total Ex GST</strong></p>
                    </td>
                    <td>
                        <p style="font-size: 14px; margin-top:5px; margin-bottom: 5px; text-align: right;">${{ number_format($sum_tot_ex_gst, 2, '.', '') }}</p>
                    </td>
                </tr>
                <tr>
                    <td>
                        <p style="font-size: 14px; margin-top:0px; margin-bottom: 5px; margin-right: 10px;"><strong>GST @ {{$invoice->client->company->tax}}%</strong></p>
                    </td>
                    <td>
                        <p style="font-size: 14px; margin-top:0px; margin-bottom: 5px; text-align: right;">${{ number_format($sum_tot_gst, 2, '.', '') }}</p>
                    </td>
                </tr>
                <tr>
                    <td>
                        <p style="font-size: 14px; margin-top:0px; margin-bottom: 5px; margin-right: 10px;"><strong>Total</strong></p>
                    </td>
                    <td>
                        <p style="font-size: 14px; margin-top:0px; margin-bottom: 5px; text-align: right;"><strong>${{ number_format($sum_tot_ex_gst + $sum_tot_gst, 2, '.', '') }}</strong></p>
                    </td>
                </tr>
            </table>
        </div>
    </div>


    <div class="p-invoice-summary row" style="clear: both; width: 100%;"><!-- display: flex; justify-content: space-between;  -->
        <div style="width: 100%;">
            <p style="font-size: 12px;">EFT to: {{$invoice->client->company->name}}. 
            </p>
            <p style="font-size:12px;">
                @if($invoice->client->company->id == 1)
                    BSB: {{ $invoice->client->company->bank_bsb }} ACC: {{ $invoice->client->company->bank_acc_no }}
                @else
                    ASB Bank: {{ $invoice->client->company->bank_bsb }}-{{$invoice->client->company->bank_acc_no}}
                @endif
            </p>
            {{-- <p style="font-size: 12px;">
                {{$invoice->client->company_id == 1 ? 'ABN' : 'IRD'}}: {{ $invoice->client->company->abn }} 
            </p> --}}
            <p style="font-size: 12px;">
                (Swift Code: {{ $invoice->client->company->swift_code }} )
            </p>
            {{-- <p style="font-size: 12px;">Cheques made payable to Clear Choice Window Cleaning Pty. Ltd.</p> --}}
            <p style="font-size: 12px;">Please quote TAX INVOICE (Ref Number) on all payment transactions.</p>
            <p style="font-size: 12px;">Thank you in advance for your prompt payment.</p>
            <p style="font-size: 12px;">Late Fees Apply</p>
            {{-- <p style="font-size: 12px;">CCNW varies its prices in accordance with the most recent quarterly consumer price index for Sydney.</p> --}}
            {{-- <p style="font-size: 12px;">As a result, CCNW will be varying our prices for the 2019/2020 fiscal year. This minor price change will be reflected on your next invoice. Thank you for understanding that this price increase means that we can continue to maintain the superior standard of our services for the coming year.</p> --}}

            
            @if ($invoice->client->cpiEmail)
                {{-- CPI email --}}
                <p style="font-size: 12px; text-align:justify;">
                As you may be aware from time to time CCNW varies its prices only due to CPI increases, in accordance with the most recent consumer price index for Sydney. The most recent consumer price index for Sydney is 7.3% and therefore we would normally increase our prices by that amount however, in an effort to assist our clients as we exit difficult times, we will only be increasing our prices by 3.65%. Although this increase may only be a matter of cents on charges, as our costs rise with CPI, this is a must for any business who wishes to remain in the market and servicing clientele long term. This minor price change will be reflected on your July invoice.
                We also want to take this opportunity to thank you kindly for the work to date and we look forward to working with you further as it has been a pleasure.
                </p>
                {{-- end CPI email --}}
            @endif

            <p style="font-size: 18px;"><strong>Payment net {{$invoice->client->invoice_terms}} days from month end</strong></p>

            {{-- <p style="font-size: 12px; margin-bottom: 0px;">Please note:</p>
            <p style="font-size: 12px; margin-top: 0px;">Charge dates on invoice may differ slightly from clean dates due to unforseen circumstances such as weather and rescheduling. For this reason calling cards are left for every service.</p> --}}
        </div>
    </div><!-- end .p-invoice-summary -->
</div>
</body>

</html>






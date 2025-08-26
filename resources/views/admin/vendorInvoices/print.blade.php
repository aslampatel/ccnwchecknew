<div class="p-vendor-invoice" style="width: 700px; margin: 0 auto; font-family: 'Source Sans Pro', sans-serif;"><!-- display: flex; flex-direction: column; -->

    <div class="p-vendor-head row" style=""><!-- display: flex; justify-content: space-between; height: 185px; clear: both; -->
        <h1 style=" font-family: 'Source Sans Pro', sans-serif; font-size: 40px; line-height: 40px; margin-top: 10px; float: left;">Tax Invoice</h1>
    </div>

    <div class="p-invoice-address row" style="width: 100%; clear: both;">
        <div style="margin-bottom: 5px;">
            <p><strong>To</strong></p>
        </div>

        <table style="width: 100%; margin-top: 20px;">
            <tbody style="width: 100%;">
                <tr>
                    <td style="width: 50%; font-size: 12px; padding-left: 50px">Clear Choice Nationwide</td>
                    <td style="width: 50%; text-align: right; font-size: 12px;"><strong>{{ $vendorInvoice->vendor->user->first_name }} {{ $vendorInvoice->vendor->user->last_name }}</strong></td>
                </tr>
                <tr>
                    <td style="width: 50%; font-size: 12px; padding-left: 50px">PO Box 787</td>
                    <td style="width: 50%; text-align: right; font-size: 12px;">{{ $vendorInvoice->vendor->address->address_line_1 }}</td>
                </tr>
                <tr>
                    <td style="width: 50%; font-size: 12px; padding-left: 50px">Freshwater</td>
                    <td style="width: 50%; text-align: right; font-size: 12px;">{{ $vendorInvoice->vendor->address->address_line_2 }}</td>
                </tr>
                <tr>
                    <td style="width: 50%; font-size: 12px; padding-left: 50px">1300 229 228</td>
                    <td style="width: 50%; text-align: right; font-size: 12px;">{{ $vendorInvoice->vendor->address->suburb }}</td>
                </tr>
                <tr>
                    <td style="width: 50%; font-size: 12px; padding-left: 50px">FAX (02) 8079 0760</td>
                    <td style="width: 50%; text-align: right; font-size: 12px;">{{ $vendorInvoice->vendor->address->state }}</td>
                </tr>
                <tr>
                    <td style="width: 50%; font-size: 12px; padding-left: 50px"></td>
                    <td style="width: 50%; text-align: right; font-size: 12px;">{{ $vendorInvoice->vendor->address->postcode }}</td>
                </tr>
<!--                 <tr>
                    <td style="width: 100%; text-align: left; font-size: 12px; padding-left: 50px" colspan="2">receivable@ccnw.com.au</td>
                </tr>
                <tr>
                    <td style="width: 100%; text-align: left; font-size: 12px; padding-left: 50px" colspan="2">www.ccnw.com.au</td>
                </tr> -->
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
                        <p style="margin-bottom: 0; margin-top: 25px; font-size: 12px;">{{$vendorInvoice->created_at}}</p>
                    </td>
                </tr>
                <tr>
                    <td style="width: 50%;">
                        <p style="margin-bottom: 0; margin-top: 0; font-size: 12px;"><strong>Tax Invoice Ref</strong></p>
                    </td>
                    <td style="width: 50%; text-align: right;">
                        <p style="margin-bottom: 0; margin-top: 0; font-size: 12px;">{{$vendorInvoice->id}}</p>
                    </td>
                </tr>
                <tr>
                    <td style="width: 50%;">
                        <p style="margin-bottom: 0; margin-top: 0; font-size: 12px;"><strong>ABN</strong></p>
                    </td>
                    <td style="width: 50%; text-align: right;">
                        <p style="margin-bottom: 0; margin-top: 0; font-size: 12px;">{{$vendorInvoice->vendor->abn}}</p>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>


    <div class="p-invoice-details row" style="clear: both;">
        <h2>Invoice Summary</h2>

        <table style="width: 100%;">
            <thead style="border-bottom: 2px solid #000; border-top: 2px solid #000;">
                <tr>
                    <td style="width: 20%;">
                        <p style="margin-top: 0px; margin-bottom: 0px; font-size: 12px; padding-top: 5px;"><strong>Job ID, Job Name</strong></p>
                    </td>
                    <td style="width: 15%;">
                        <p style="margin-top: 0px; margin-bottom: 0px; font-size: 12px; padding-top: 5px;"><strong>Date of work</strong></p>
                    </td>
                    <td style="width: 20%;">
                        <p style="margin-top: 0px; margin-bottom: 0px; font-size: 12px; padding-top: 5px;"><strong>Type/Notes/Proof of Service Link</strong></p>
                    </td>
                    <td style="width: 10%;">
                        <p style="margin-top: 0px; margin-bottom: 0px; font-size: 12px; padding-top: 5px;"><strong>exGST</strong></p>
                    </td>
                    <td style="width: 10%;">
                        <p style="margin-top: 0px; margin-bottom: 0px; font-size: 12px; padding-top: 5px;"><strong>GST</strong></p>
                    </td>
                    <td style="width: 10%;">
                        <p style="margin-top: 0px; margin-bottom: 0px; font-size: 12px; padding-top: 5px;"><strong>Price</strong></p>
                    </td>
                </tr>
            </thead>

            <tbody>
                <?php $sum_tot_ex_gst = 0 ?>
                <?php $sum_tot_gst = 0 ?>
                <?php $sum_inv_total = 0 ?>

                @forelse($vendorInvoice->vendorInvoiceJobRecords as $invoiceJobRecord)
                <tr>
                    <td style="width: 20%;">
                        <p style="margin-top: 5px; margin-bottom: 5px; font-size: 12px;">{{ $invoiceJobRecord->job->id }}
                            - {{ $invoiceJobRecord->job->name }}
                            {{-- @if(!empty($invoiceJobRecord->job->address)) <br /> {{$invoiceJobRecord->job->address->address_payload_constructed}}@endif --}}
                        </p>
                    </td>
                    <td style="width: 15%;">
                        <p style="margin-top: 5px; margin-bottom: 5px; font-size: 12px;">{{ $invoiceJobRecord->completed_at }}</p>
                    </td>
                    <td style="width: 20%;">
                        <p style="margin-top: 5px; margin-bottom: 5px; font-size: 12px;">
                            <a href="{{\URL::route('admin.job.record.proof_of_work', ['record' => $invoiceJobRecord->record_id ] )}}">{{ $invoiceJobRecord->job->type }}</a>
                        </p>
                    </td>
                    <td style="width: 10%;">
                        <p style="margin-top: 5px; margin-bottom: 5px; font-size: 12px;">{{ number_format($invoiceJobRecord->subtotal, 2, '.', '') }}</p>
                    </td>
                    <td style="width: 10%;">
                        <p style="margin-top: 5px; margin-bottom: 5px; font-size: 12px;">{{ number_format($invoiceJobRecord->tax, 2, '.', '') }}</p>
                    </td>
                    <td style="width: 10%;">
                        <p style="margin-top: 5px; margin-bottom: 5px; font-size: 12px;">{{  number_format($invoiceJobRecord->total, 2, '.', '') }}</p>
                    </td>
                </tr>
                <?php $sum_tot_ex_gst += $invoiceJobRecord->subtotal ?>
                <?php $sum_tot_gst += $invoiceJobRecord->tax ?>
                <?php $sum_inv_total += $invoiceJobRecord->total ?>

                @empty
                <tr>
                    <td>
                        <p>You have no invoices yet!</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div><!-- end .p-invoice-details -->


    <div class="p-invoice-totals" style="width: 100%; clear: both; margin-top: 30px; border-top: 2px solid #000;"><!-- display: flex; -->
        <div style="float: right; width: 40%;">
            <table style="float: right; width: 100%;">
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
                        <p style="font-size: 14px; margin-top:0px; margin-bottom: 5px; margin-right: 10px;"><strong>GST @ {{$vendorInvoice->vendor->company->tax}}%</strong></p>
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
                        <p style="font-size: 14px; margin-top:0px; margin-bottom: 5px; text-align: right;"><strong>${{ number_format($sum_inv_total, 2, '.', '') }}</strong></p>
                    </td>
                </tr>
            </table>
        </div>
    </div>


    <!--<div class="p-invoice-summary row" style="clear: both; width: 100%; position: relative; top: -75px;">
         <div style="width: 50%; float: left;">
            <p style="font-size: 14px;">EFT TO: Clear Choice Window Cleaning Pty Ltd. BSB 062 251 ACC 10135552</p>
            <p style="font-size: 14px;">Cheques made payable to Clear Choice Window Cleaning Pty. Ltd.</p>
            <p style="font-size: 14px;">Please quote TAX INVOICE (Ref Number) on all payment transactions.</p>
            <p style="font-size: 14px;">Thank you in advance for your prompt payment.</p>
            <p style="font-size: 14px;">Late Fees Apply</p>
            <p style="font-size: 14px;">CCNW varies its prices in accordance with the most recent quarterly consumer price index for Sydney.</p>
            <p style="font-size: 14px;">As a result, CCNW will be varying our prices for the 2017/2018 fiscal year. This minor price change will be reflected on your next invoice. Thank you for understanding that this price increase means that we can continue to maintain the superior standard of our services for the coming year.</p>

            <p style="font-size: 20px;"><strong>Payment net 15 days from month end</strong></p>

            <p style="font-size: 12px; margin-bottom: 0px;">Please note:</p>
            <p style="font-size: 12px; margin-top: 0px;">Charge dates on invoice may differ slightly from clean dates due to unforseen circumstances such as weather and rescheduling. For this reason calling cards are left for every service.</p>
        </div>
    </div --><!-- end .p-invoice-summary -->
</div>
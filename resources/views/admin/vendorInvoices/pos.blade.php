{{ json_encode($vendorInvoice) }}

<div class="p-vendor-invoice" style="width: 700px; margin: 0 auto; font-family: 'Source Sans Pro', sans-serif;">
    <div class="p-vendor-head row" style="height: 170px;">
        <h1 style=" font-family: 'Source Sans Pro', sans-serif; font-size: 30px; line-height: 40px; margin-top: 10px; float: left;">
            Proof of Service
        </h1>
        <!-- <div style="background-image: url('/img/login-logo.png'); background-size: cover; position: absolute; top: 0; right: 0; max-width: 390px; width: 390px; height: 170px; max-height: 170px; margin-left: auto;"></div> -->
        <!-- <img src="http://captya.2mm.io/img/login-logo.png" style="max-width: 350px; height: 140px; float: right;"> --><!-- old styles, max-width: 440px; height: 185px; -->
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


	<div class="p-proof-details row" style="">
        <h2>Proof of Service Summary</h2>

        <table style="width: 100%;">
            <thead style="border-bottom: 2px solid #000; border-top: 2px solid #000;">
                <tr>
                    <td style="width: 20%;">
                        <p style="margin-top: 0px; margin-bottom: 0px; font-size: 12px; padding-top: 5px;"><strong>Job No. & Location</strong></p>
                    </td>
                    <td style="width: 15%;">
                        <p style="margin-top: 0px; margin-bottom: 0px; font-size: 12px; padding-top: 5px;"><strong>Date of work</strong></p>
                    </td>
                    <td style="width: 20%;">
                        <p style="margin-top: 0px; margin-bottom: 0px; font-size: 12px; padding-top: 5px;"><strong>Type/Notes</strong></p>
                    </td>
                    <td style="width: 45%;">
                        <p style="margin-top: 0px; margin-bottom: 0px; font-size: 12px; padding-top: 5px;"><strong>Proof of Service</strong></p>
                    </td>
                </tr>
            </thead>

            <tbody>
                @forelse($vendorInvoice->vendorInvoiceJobRecords as $invoiceJobRecord)
                <tr>
                    <td style="width: 20%;">
                        <p style="margin-top: 5px; margin-bottom: 5px; font-size: 14px;">{{ $invoiceJobRecord->job->id }} 
                            @if(!empty($invoiceJobRecord->job->aworka_slug))({{$invoiceJobRecord->job->aworka_slug }})@endif 
                            - {{ $invoiceJobRecord->job->name }} 
                            @if(!empty($invoiceJobRecord->job->address)) <br /> {{$invoiceJobRecord->job->address->address_payload_constructed}}@endif
                        </p>
                    </td>
                    <td style="width: 15%;">
                        <p style="margin-top: 5px; margin-bottom: 5px; font-size: 14px;">{{ $invoiceJobRecord->completed_at }}</p>
                    </td>
                    <td style="width: 20%;">
                        <p style="margin-top: 5px; margin-bottom: 5px; font-size: 14px;">{{ $invoiceJobRecord->job->type }}</p>
                    </td>
                    <td style="width: 45%;">
                         @if(!empty($invoiceJobRecord->record->img_urls))
                            @foreach($invoiceJobRecord->record->img_urls as $img_url)
                                <img src="{{$img_url}}" style="width: 200px; height: 200px; padding-top: 15px; padding-bottom: 15px;" >
                            @endforeach
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td>
                        <p>You have no Proof of service yet!</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
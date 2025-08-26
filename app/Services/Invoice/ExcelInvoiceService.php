<?php

namespace App\Services\Invoice;

use App\Models\Invoice;
use App\Services\Invoice\Utils\ExcelUtil;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Facades\Excel;

class ExcelInvoiceService
{

    protected $invoice;

    public function __construct(Invoice $invoice)
    {
        $this->invoice = $invoice;
    }

    public function makeCsv()
    {
        $headers = [
            'Date',
            'Job/Location',
            'Proof of Service',
            'Store Code',
            'Ref',
            'Notes',
            'ex GST',
            'GST',
            'Price',
        ];

        $primaryRows = collect();
        $primaryRows->push($headers);

        $util = new ExcelUtil($this->invoice);

        $data = $this->invoice->custom ? $util->csvCustomBody($primaryRows) : $util->csvBody($primaryRows);

        $primaryRows = $data[0];
        $totalExGst  = $data[1];
        $totalGst    = $data[2];

        $primaryRows->push([
            '', '', '', '', '','Total', number_format($totalExGst, 2), number_format($totalGst, 2), number_format($totalExGst + $totalGst, 2)
        ]);

        Excel::create("INV_{$this->invoice->id}", function ($excel) use ($primaryRows) {
            $excel->sheet('Sheet 1', function ($sheet)  use ($primaryRows) {
                $sheet->fromArray($primaryRows->all(), null, 'A1', false, false);
            });
        })->store('csv', storage_path('excel/invoices'));
    }
}

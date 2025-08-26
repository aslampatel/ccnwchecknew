<?php

namespace App\Services\CsvSchedule\Modules;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Facades\Excel;

class MakeCsv
{
    protected $rounds;
    protected $headers;
    protected $filename;

    public function __construct(Collection $rounds, array $headers, string $filename)
    {
        $this->rounds = $rounds->toArray();
        $this->headers = $headers;
        $this->filename = $filename;
    }

    public function makeCsv()
    {
        // $headers = $this->headers;
        $headers = [
            'Shop',
            'Invoice Number',
            'Paid',
            'Notes',
            'Frequency Exterior',
            'Extra Exterior',
            'Dates Exterior',
            'Frequency Interior',
            'Extra Interior',
            'Dates Interior',
        ];

        $rounds = $this->rounds;

        $primaryRows = collect();

        $primaryRows->push($headers);

        foreach ($rounds as $round) {
            $r = $round['round_header']['round'];
            // add round row
            $primaryRows->push(["{$r->name} {$r->day}"]);
            foreach (($round['rows'])->values()->toArray() as $row) {
                $primaryRows->push($row);
            }
        }

        // format cells for the round row
        $rowIndices = collect();
        foreach ($primaryRows as $index => $row) {
            // 3 because it reads from 1 and adds 2 padding rows;
            if (count($row) == 1) $rowIndices->push($index + 2);
        }

        Excel::create($this->filename, function ($excel) use ($primaryRows, $rowIndices) {
            $excel->sheet('Sheet 1', function ($sheet)  use ($primaryRows, $rowIndices) {
                $sheet->fromArray($primaryRows->all(), null, 'A1', false, false);

                foreach ($rowIndices as $index) {
                    $sheet->mergeCells("A{$index}:J{$index}");
                    $sheet->cells("A{$index}:J{$index}", function ($cells) {
                        // manipulate the range of cells
                        $cells->setBackground('#efefef');
                        $cells->setFontWeight('bold');
                        $cells->setAlignment('center');
                    });
                }
            });
        })->store('xlsx', storage_path('schedules'));
    }
}

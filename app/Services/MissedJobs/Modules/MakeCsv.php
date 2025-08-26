<?php

namespace App\Services\MissedJobs\Modules;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Facades\Excel;

class MakeCsv
{
    /**
     * from the missedjobs model
     */
    protected $rows;
    protected $filename;

    public function __construct(array $rows, string $filename)
    {
        $this->rows = $rows;
        $this->filename = $filename;
    }

    public function makeCsv()
    {
        $headers = [
            'Record Id',
            'Job Id',
            'Job Name',
            'Job Type',
            'Round Name',
            'Expected Service Date',
        ];

        $rows = $this->rows;

        $primaryRows = collect();

        $primaryRows->push($headers);

        foreach ($rows as $row) {
            $primaryRows->push($row);
        }

        Excel::create($this->filename, function ($excel) use ($primaryRows) {
            $excel->sheet('Sheet 1', function ($sheet)  use ($primaryRows) {
                $sheet->fromArray($primaryRows->all(), null, 'A1', false, false);
            });
        })->store('xlsx', storage_path('missed_jobs'));
    }
}

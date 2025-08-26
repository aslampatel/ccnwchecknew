<?php

namespace App\Services\Invoice\Utils;

use App\Models\Invoice;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use URL;

class ExcelUtil
{
    private $rate;
    private $invoice;

    public function __construct(Invoice $invoice)
    {
        $this->invoice = $invoice;
        $this->rate = $invoice->client->company->tax / 100;
    }


    public function csvBody(Collection $primaryRows): array
    {
        $totalExGst = 0;
        $totalGst = 0;

        foreach ($this->invoice->invoiceJobRecords()->join('jobs', 'jobs.id', '=', 'invoice_job_records.job_id')
            ->groupBy(['jobs.store_name', 'jobs.location_name'])
            ->orderBy('jobs.store_name', 'asc')
            ->orderBy('jobs.location_name', 'asc')
            ->select('jobs.store_name', 'jobs.location_name')
            ->get() as $pairs) {

            $totalGroupExGst = 0;
            $totalGroupGst = 0;

            $query = $this->invoice->invoiceJobRecords()
                ->whereHas('job', function ($q) use ($pairs) {
                    $q->where('store_name', $pairs->store_name)
                        ->where('location_name', $pairs->location_name);
                })
                ->leftJoin('records', 'records.id', '=', 'record_id')
                ->with(['job.round', 'record'])
                ->orderBy('records.due_date', 'asc')
                ->get();


            // processed and sort
            $query = $query->map(function ($ijr) {
                $dts = null;
                if ($ijr->record && $ijr->record->photos()->count() > 0) {
                    $dts = Carbon::parse($ijr->record->photos()->latest()->first()->taken_at)->timestamp;
                } elseif ($ijr->record) {
                    $dts = Carbon::parse($ijr->record->due_date)->timestamp;
                }

                $ijr->processed_date_time = $dts;
                return $ijr;
            })->sortBy('processed_date_time');

            foreach ($query as $record) {

                $primaryRows->push($this->rowBody($record));

                $totalExGst += $record->subtotal;
                $totalGst += ($record->subtotal * $this->rate);

                $totalGroupExGst += $record->subtotal;
                $totalGroupGst += $record->subtotal * $this->rate;
            }

            $primaryRows->push([
                '', '', '', '','','Subtotal', number_format($totalGroupExGst, 2), number_format($totalGroupGst, 2), number_format($totalGroupExGst + $totalGroupGst, 2)
            ]);

            // blanks
            $primaryRows->push([]);
        }
        return [$primaryRows, $totalExGst, $totalGst];
    }


    public function csvCustomBody(Collection $primaryRows): array
    {
        $totalExGst = 0;
        $totalGst = 0;

        foreach ($this->invoice->invoiceJobRecords()->with('job')->get()->sortBy('job.store_name')->groupBy('job.store_name') as $group) {
            foreach ($group->sortBy('job.name')->groupBy('job.location_name') as $key => $recordRound) {
                // group subtotal

                $totalGroupExGst = 0;
                $totalGroupGst = 0;

                foreach ($recordRound->sortBy('completed_at') as $record) {
                    $primaryRows->push($this->rowBody($record));

                    $totalExGst += $record->subtotal;
                    $totalGst += ($record->subtotal *  $this->rate);

                    $totalGroupExGst += $record->subtotal;
                    $totalGroupGst += $record->subtotal *  $this->rate;
                }
                $primaryRows->push([
                    '', '', '', '','','Subtotal', number_format($totalGroupExGst, 2), number_format($totalGroupGst, 2), number_format($totalGroupExGst + $totalGroupGst, 2)
                ]);
            }

            // blanks
            $primaryRows->push([]);
        }

        return [$primaryRows, $totalExGst, $totalGst];
    }

    private function rowBody($record): array
    {
        $recordDate = $record->record->latest_taken_at ?? $record->record->due_date ?? $record->completed_at;
        $row = [];
        $row[] = (new Carbon($recordDate))->format('d/m/Y');
        $row[] = $record->job ? "{$record->job->id} - {$record->job->name}" : 'N/A';
        $row[] = $record->record && $record->record->photos()->first() ?
            $record->record->photos()->get()->map(function ($photo, $index) use ($record) {
                return URL::route('admin.job.record.proof_of_work', ['record' => $record->record, 'referrer' => $index]);
            })->implode(', ')
            : '';
        $row[] = $record->job->store_code ?? 'N/A';
        $row[] = '';
        $row[] = $record->job->type ?? $record->notes;
        $row[] = number_format($record->subtotal, 2);
        $row[] = round($record->subtotal * $this->rate, 3);
        $row[] = $record->subtotal + round(($record->subtotal * $this->rate), 3);

        return $row;
    }
}

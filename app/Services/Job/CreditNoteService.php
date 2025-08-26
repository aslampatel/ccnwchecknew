<?php


namespace App\Services\Job;

use App\Models\Job;
use Carbon\Carbon;

/**
 * @deprecated - new requirements new credit note job, create upcoming instead of completed record.
 */
class CreditNoteService
{
    protected $job;

    public function __construct(Job $job)
    {
        $this->job = $job;
    }

    public function createEmptyRecord()
    {
        // delete all upcoming records;
        $this->job->upcomingRecords()->delete();

        $this->job->records()->create([
            'vendor_id' => $this->job->vendor->id,
            'due_date' => $this->job->first_service_date,
            'price' => $this->job->price,
            'status' => 'upcoming',
        ]);
    }
}

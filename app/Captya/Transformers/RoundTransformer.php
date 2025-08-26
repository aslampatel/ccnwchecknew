<?php

namespace App\Captya\Transformers;

use App\Models\FrequencyRuleJob;
use App\Models\Job;
use App\Models\Record;
use App\Models\Round;
use Carbon\Carbon;

class RoundTransformer extends Transformer
{
    /**
     * Resource name of the json object.
     *
     * @var string
     */
    protected $resourceName = 'round';

    /**
     * The possible relationships that could be eager loaded.
     *
     * @var array
     */
    protected $relationships = [
        'address' => 'address',
        'company' => 'company',
        'jobs'    => 'jobs',
        'vendor'  => 'vendor',
    ];

    /**
     * Apply the transformation.
     *
     * @param $data
     * @return mixed
     */
    public function transform($data)
    {
        $exceptJobIds = $data->jobs()
            ->where('status', Job::ACTIVE)
            ->whereHas('frequencyRules', function ($q1) {
                $q1->where('is_one_time', true)
                    ->where('frequency_rule_job.is_active', FrequencyRuleJob::ACTIVATED);
            })
            ->whereDoesntHave('records', function ($q) {
                $q->where('status', Record::UPCOMING);
            })->pluck('id');

        $this->transformed = [
            'id'          => $data->id,
            'name'        => $data->name,
            'status'      => $data->status,
            'job_count'   => $data->jobs()->where('status', Job::ACTIVE)->isNotCreditNote()->whereNotIn('jobs.id', $exceptJobIds)->count(),
            'missed_job_count' => Record::where('status', Record::MISSED)
                ->whereNull('deleted_at')
                ->whereDate('due_date', '>=', Carbon::today()->startOfMonth()->format('Y-m-d'))
                ->whereDate('due_date', '<=', Carbon::today()->endOfMonth()->format('Y-m-d'))
                ->whereHas('job', function ($q) use ($exceptJobIds, $data) {
                    $q->where('round_id', $data->id)
                        ->whereNull('deleted_at')
                        ->where('status', Job::ACTIVE)
                        ->isNotCreditNote()
                        ->whereNotIn('id', $exceptJobIds);
                })
                ->count(),
            'round_price' => $data->jobs()->where('status', 'active')->isNotCreditNote()->whereNotIn('jobs.id', $exceptJobIds)->sum('price'),
            'day'         => $data->day ? $data->day : null, // 0 is null
            'vendor_sort_id'        => $data->vendor_sort_id,
            'subcontractor_sort_id' => $data->subcontractor_sort_id,
        ];

        // Apply any required embeds
        $this->applyEmbeds($data);
        // Return the transformed response
        return $this->transformed;
    }

    /**
     * Embed the address relationship.
     *
     * @param App\Transformers\AddressTransformer
     * @param $data
     * @return mixed
     */
    public function embedAddress($data)
    {
        $this->transformed = $this->transformed + [
            'address' => (new AddressTransformer)->transform($data->address)
        ];
    }

    /**
     * Embed the company relationship.
     *
     * @param App\Transformers\CompanyTransformer
     * @param $data
     * @return mixed
     */
    public function embedCompany($data)
    {
        $this->transformed = $this->transformed + [
            'company' => (new CompanyTransformer)->transform($data->company)
        ];
    }

    /**
     * Embed the jobs relationship.
     *
     * @param App\Transformers\JobTransformer
     * @param $data
     * @return mixed
     */
    public function embedJobs($data)
    {
        $this->transformed = $this->transformed + [
            'jobs' => $data->jobs->map(function ($job) {
                return (new JobTransformer)->transform($job);
            })
        ];
    }

    /**
     * Embed the vendor relationship.
     *
     * @param $data
     * @return mixed
     */
    public function embedVendor($data)
    {
        $this->transformed = $this->transformed + [
            'vendor' => (new VendorTransformer)->transform($data->vendor)
        ];
    }
}

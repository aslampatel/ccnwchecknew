<?php

namespace App\Jobs\Aworka;

use App\Models\AworkaCategoryType;
use App\Models\Company;
use App\Models\Job;
use App\Models\JobType;
use App\Models\Round;
use App\Models\User;
use App\Models\Vendor;
use App\Services\Aworka\Modules\GetNextAvailableJobAfterCovid;
use App\Services\Aworka\Modules\JobFrequencyRuleService;
use App\Services\Aworka\Modules\MakeClient;
use App\Services\Aworka\Modules\MakeJobSpec;
use App\Services\Aworka\Modules\UpdateJob;
use App\Services\AworkaAddresses\Modules\MakeAddress;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class ReadAworkaJobCsv implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private $filename;
    private $company;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(string $filename, Company $company)
    {
        //
        $this->filename = $filename;
        $this->company = $company;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        //
        $lines = [];
        $fhandle = fopen(storage_path($this->filename), 'r');
        while (!feof($fhandle)) {

            $csvLine = fgetcsv($fhandle, 0, ',');

            if ($csvLine[0] != 'Client' && $csvLine !== false) $lines[] = $csvLine;
        }
        fclose(($fhandle));

        foreach ($lines as $line) {

            $jobSpec = (new MakeJobSpec($line))->makeJobSpec();

            // deleted skip
            if ($jobSpec->getStatus() != 'Active' && $jobSpec->getStatus() != 'Suspended') continue;

            // skip next due
            if (empty($jobSpec->getNextDue())) {
                // if next due is empty; use last done date time
                $jobSpec->setNextDue($jobSpec->getLastDoneOrSkipped());
            };

            $job = Job::where('aworka_slug', "JS{$jobSpec->getAworkaId()}")->first();

            if ($job && !empty($jobSpec->getAworkaId())) {
                // $updateJob = new UpdateJob($job, $jobSpec);
                // $updateJob->update();
            } else {
                var_dump('new job: ' . $jobSpec->getAworkaId());
                $notes = "Notes: {$jobSpec->getNotes()} \n Description: {$jobSpec->getDescription()}";

                $aworkaType = AworkaCategoryType::where('aworka_task', 'like', "%{$jobSpec->getTask()}%")->first();

                if (!$aworkaType)
                    $aworkaType = AworkaCategoryType::create([
                        'aworka_task' => $jobSpec->getTask(),
                        'aworka_type'   => strpos(strtolower($jobSpec->getTask()), 'outside') === false ? 'Outside' : 'Inside'
                    ]);

                $type = JobType::firstOrCreate(
                    [
                        'job_type_name' =>  "{$aworkaType->aworka_type} - {$jobSpec->getTask()}",
                        'company_id' => $this->company->id,
                    ],
                    [
                        'type' => $aworkaType->aworka_type,
                    ]
                );

                $vendor = Vendor::where('vendor_name', $jobSpec->getUser())->first();

                if (!$vendor) continue;

                $makeEntity = new MakeClient($jobSpec, $this->company);
                $entity = $makeEntity->makeEntity();

                $roundAddress = (new MakeAddress($jobSpec->getRoundAddress(), $this->company))->makeAddress();

                if (!empty($jobSpec->getJobAddress())) {
                    $makeAddress = new MakeAddress($jobSpec->getJobAddress(), $this->company);
                    $jobAddress = $makeAddress->makeAddress();
                } else {
                    $jobAddress = $roundAddress;
                }

                $round = Round::firstOrCreate(
                    [
                        'name' => $jobSpec->getRound(),
                        'company_id'    => $this->company->id,
                    ],
                    [
                        'status'        => 'active',
                        'address_id'    => $roundAddress ? $roundAddress->id : null,
                        'vendor_id'     => $vendor->id
                    ]
                );
                // $nextDue = Carbon::parse($jobSpec->getNextDue());

                $nextReopening = (new GetNextAvailableJobAfterCovid($jobSpec))->getNextDueDate();

                // price can be either ex GST or inc GST
                $price = (float) str_replace(',', '', $jobSpec->getPrice());
                $price = trim($jobSpec->getSalesTax()) == 'ex GST' ? $price : round($price / 1.1, 2); // all price should be excluded gst

                // job name
                if (!empty($jobSpec->getJobCompany())) {
                    if (!empty($jobSpec->getJobAddress())) {
                        $jobName = $jobSpec->getJobCompany() . ", {$jobSpec->getJobAddress()}";
                    } else {
                        $jobName = $jobSpec->getJobCompany();
                    }
                } else {
                    $jobName =  $entity->client->name;
                }

                $job = Job::create([
                    'company_id'            => $this->company->id,
                    'status'                => $jobSpec->getStatus() == 'Active' ? 'active' : 'paused',
                    'price'                 => $price,
                    'first_service_date'    => Carbon::createFromFormat('d/m/Y',  !empty($jobSpec->getStartDate()) ? $jobSpec->getStartDate() : $jobSpec->getNextDue()),
                    'aworka_slug'           => "JS{$jobSpec->getAworkaId()}",
                    'notes'                 => $notes,
                    'type'                  => $type->job_type_name,
                    'name'                  => $jobName,
                    'job_type_id'           => $type->id,
                    'round_id'              => $round->id,
                    'address_id'            => $jobAddress->id,
                    'vendor_id'             => $vendor->id,
                    'entity_id'             => $entity->id,
                    'auto_complete'         => true,
                    'store_code'            => $jobSpec->getStoreCode(),
                ]);


                $job->records()->create([
                    'job_id' => $job->id,
                    'price' => $price,
                    'vendor_id' => $vendor->id,
                    'due_date' => $nextReopening,
                    'status' =>  $nextReopening->greaterThanOrEqualTo(Carbon::today()) ? 'upcoming' : 'overdue',
                    'safety_status' => 'none',
                    'complaint_status' => 'none',
                ]);

                $jobFqRuleService = new JobFrequencyRuleService($job, $jobSpec, $nextReopening);
                $jobFqRuleService->createFrequencyRule();

                // dispatch(new AworkaJobSpecific(
                //     $jobSpec,
                //     $job
                // ));
                // sleep(0.5);
            }
        }
    }
}

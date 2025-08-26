<?php

namespace App\Services\MissedJobs\Models;

use App\Services\MissedJobs\Models\BaseModel;

class MissedJob extends BaseModel
{
    protected $recordId;
    protected $jobId;
    protected $jobName;
    protected $jobType;
    protected $roundName;
    protected $expectedDate;

    public function __construct()
    {
        $this->arrayable = [
            'recordId'      => 'recordId',
            'jobId'         => 'jobId',
            'jobName'       => 'jobName',
            'jobType'       => 'jobType',
            'roundName'     => 'roundName',
            'expectedDate'  => 'expectedDate'
        ];
    }

    /**
     * Get the value of recordId
     */
    public function getRecordId(): int
    {
        return $this->recordId;
    }

    /**
     * Set the value of recordId
     *
     * @return  void
     */
    public function setRecordId(int $recordId): void
    {
        $this->recordId = $recordId;
    }

    /**
     * Get the value of jobId
     */
    public function getJobId(): int
    {
        return $this->jobId;
    }

    /**
     * Set the value of jobId
     *
     * @return  void
     */
    public function setJobId(int $jobId): void
    {
        $this->jobId = $jobId;
    }

    /**
     * Get the value of jobName
     */
    public function getJobName(): string
    {
        return $this->jobName;
    }

    /**
     * Set the value of jobName
     *
     * @return  void
     */
    public function setJobName(string $jobName): void
    {
        $this->jobName = $jobName;
    }
    /**
     * Get the value of jobType
     */
    public function getJobType(): string
    {
        return $this->jobType;
    }

    /**
     * Set the value of jobType
     *
     * @return  void
     */
    public function setJobType(string $jobType): void
    {
        $this->jobType = $jobType;
    }

    /**
     * Get the value of roundName
     */
    public function getRoundName(): string
    {
        return $this->roundName;
    }

    /**
     * Set the value of roundName
     *
     * @return  self
     */
    public function setRoundName(string $roundName): void
    {
        $this->roundName = $roundName;
    }

    /**
     * Get the value of expectedDate
     */
    public function getExpectedDate(): string
    {
        return $this->expectedDate;
    }

    /**
     * Set the value of expectedDate
     *
     * @return  void
     */
    public function setExpectedDate(string $expectedDate): void
    {
        $this->expectedDate = $expectedDate;
    }
}

<?php

namespace App\Captya\Filters;

use Auth;

class JobFilter extends Filter
{
    /**
     * Filter by round.
     * Get all the jobs in a round by round id
     *
     * @param string $id
     * @return \Illuminate\Database\Eloquent\Builder
     */
    protected function round($id)
    {
        return $this->builder->whereRoundId($id);
    }
}

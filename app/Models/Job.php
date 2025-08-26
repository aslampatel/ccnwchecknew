<?php

namespace App\Models;

use App\Models\Offer;
use App\Models\RegionalReview;
use App\Captya\Filters\Filterable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Venturecraft\Revisionable\RevisionableTrait;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Notifications\Notifiable;


class Job extends Model
{
    use SoftDeletes, Filterable, RevisionableTrait,Notifiable;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'jobs';

    /**
     * Enable the storing of model creation as revision
     *
     * @var boolean
     */
    protected $revisionCreationsEnabled = true;

    protected $revisionEnabled = true;

    const ACTIVE = 'active';
    const PAUSED = 'paused';
    const CANCELLED = 'cancelled';


    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'company_id',
        'entity_id',
        'vendor_id',
        'round_id',
        'address_id',
        'name',
        'price',
        'type',
        'job_code',
        'status',
        'first_service_date',
        'last_service_date',
        'notes',
        'vendor_sort_id',
        'subcontractor_sort_id',
        'auto_complete',
        'aworka_slug',
        'job_type_id',
        'use_fixed_price',
        'fixed_price',
        'store_code',
        'is_credit_note',
        'location_name',
        'store_name',
        'credit_note_job_id',
        'sale_rep1_id',
        'sale_rep2_id',
        'sale_rep1_percentage',
        'sale_rep2_percentage',
        'email'
    ];

    protected $appends = [
        'times_completed',
        'is_active',
        'is_cancelled',
        'is_paused',
        'is_new',
        'location',
        // 'action_type',
        // 'job_first_name',
        // 'job_last_name',
    ];

    /**
     * The attributes that should be mutated to dates.
     *
     * @var array
     */
    protected $dates = ['first_service_date'];

    /**
     * Job validation rules
     *
     * @return array
     */
    public function rules()
    {
        return [
            'job.name'               => 'required|max:255',
            'job.type_code.primary'  => 'required|max:255',
            'job.price'              => 'required|numeric',
            'rule.rule_id.primary'   => ['required_unless:job.type_code.primary,227'],
            'rule.effective_from'    => ['required_unless:job.type_code.primary,227'],
        ];
    }

    /**
     * Job validation messages
     *
     * @return array
     */
    public function messages()
    {
        return [
            'job.name.required'                  => 'Please give your client a name',
            'job.name.max'                       => 'The client name can\'t exceed 255 characters',
            'job.price.required'                 => 'Please provide a price for your job',
            'job.price.numeric'                  => 'The job price must be a number',
            'job.type_code.primary.required'     => 'Please select a job type',
            'job.type.required'                  => 'Please select a job type',
            'job.entity_id.required'             => 'Please select a client entity for the job',
            'rule.rule_id.primary.required'      => 'Please select a rule for the job',
            'rule.effective_from.required'       => 'Please select a date when the rule will be effective',
        ];
    }


    protected function getActiveRuleAttribute()
    {
        return $this->activeRule()->get();
    }

    protected function getTimesCompletedAttribute()
    {
        return $this->completeRecords()->count();
    }

    /*
    |--------------------------------------------------------------------------
    | Eloquent Relationships
    |--------------------------------------------------------------------------
    */

    /**
     * Get the regional reviews of this Job
     *
     * @return Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function regionalReviews()
    {
        return $this->hasMany('App\Models\RegionalReview');
    }

    /**
     * Get the address of this Job
     *
     * @return Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function address()
    {
        return $this->belongsTo('App\Models\Address');
    }

    /**
     * Get the company that this Job belongs to
     *
     * @return Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function company()
    {
        return $this->belongsTo('App\Models\Company');
    }

    /**
     * Get the client entity that this Job belongs to
     *
     * @return Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function entity()
    {
        return $this->belongsTo('App\Models\Entity');
    }

    /**
     * Get the vendor that is assigned to this job
     *
     * @return Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function vendor()
    {
        return $this->belongsTo('App\Models\Vendor');
    }

    /**
     * Get the frequency rules of this Job
     *
     * @return Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function frequencyRules()
    {
        return $this->belongsToMany(FrequencyRule::class)
            ->withPivot(['id', 'effective_from', 'is_active'])
            ->withTimestamps()
            ->whereNull('frequency_rule_job.deleted_at');
    }

    /**
     * Get the currently active frequency rule of this job
     */
    public function activeRule()
    {
        // Get the current date
        $now = \Carbon\Carbon::now();

        return $this->frequencyRules()
            ->where('frequency_rule_job.is_active', FrequencyRuleJob::ACTIVATED)
            ->orderBy('frequency_rule_job.effective_from', 'desc')
            ->limit(1);
    }

    /**
     * Get the next applicable frequency rule for this job
     */
    public function nextApplicableRule()
    {
        // Get the current date
        $now = \Carbon\Carbon::today();

        return $this->frequencyRules()
            ->where('frequency_rule_job.is_active', FrequencyRuleJob::PENDING_ACTIVATION)
            ->orderBy('frequency_rule_job.effective_from', 'asc')
            ->limit(1);
    }

    /**
     * Get the offers of this Job
     *
     * @return Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function offers()
    {
        return $this->hasMany('App\Models\Offer');
    }

    /**
     * Get the round that this Job belongs to
     *
     * @return Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function round()
    {
        return $this->belongsTo('App\Models\Round');
    }

    /**
     * Get the records of this Job
     *
     * @return Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function records()
    {
        return $this->hasMany('App\Models\Record')->whereNull('deleted_at');
    }

    /**
     * Get the records of this Job
     *
     * @return Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function latestTwoRecords()
    {
        return $this->hasMany('App\Models\Record')->whereNull('deleted_at')->orderBy('id', 'desc')->limit(2);
    }


    /**
     * Get the upcoming records of this Job
     *
     * @return Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function upcomingRecords()
    {
        return $this->records()->whereStatus('upcoming');
    }

    /**
     * Get the accepted  records of this Job
     *
     * @return Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function acceptedRecords()
    {
        return $this->records()->whereStatus('accepted');
    }

    /**
     * Get the overdue records of this Job
     *
     * @return Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function overdueRecords()
    {
        return $this->records()->whereStatus('overdue');
    }

    /**
     * Get the complete records of this Job
     *
     * @return Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function completeRecords()
    {
        return $this->records()->whereIn('status', ['complete', 'uploaded', 'missed']);
    }

    /**
     * Get the cancelled records of this Job
     *
     * @return Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function cancelledRecords()
    {
        return $this->records()->whereStatus('cancelled');
    }
    /**
     * Get the missed records of this Job
     *
     * @return Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function missedRecords()
    {
        $firstDay = Carbon::today()->startOfMonth();
        $lastDay  = Carbon::today()->endOfMonth();
        return $this->records()->whereStatus('missed')->whereDate('due_date', '>=', $firstDay->copy()->format('Y-m-d'))
            ->whereDate('due_date', '<=', $lastDay->copy()->format('Y-m-d'));
    }

    /**
     * Get the complete record that has the most recent due date
     */
    public function latestCompleteRecord()
    {
        return $this->completeRecords()->orderBy('due_date', 'desc')->limit(1);
    }

    /**
     * Get the overdue record that has the most recent due date
     */
    public function latestOverdueRecord()
    {
        return $this->overdueRecords()->orderBy('due_date', 'desc')->limit(1);
    }


    /**
     * Get the latest upcoming record that has the most recent due date
     */
    public function latestRecords()
    {
        return $this->records()->where('status', Record::UPCOMING)->whereDate('due_date', '>=', Carbon::today()->startOfMonth()->format('Y-m-d'))->orderBy('due_date', 'desc');
    }

    /**
     * Get all of the job's uploads
     */
    public function attachments()
    {
        return $this->morphMany('App\Models\Attachment', 'attachable');
    }


    public function missedJobs()
    {
        return $this->hasMany(MissedJob::class);
    }


    public function monthlyJobOccurances()
    {
        return $this->hasMany(MonthlyJobOccurance::class)->whereDate('date', Carbon::today()->startOfMonth());
    }


    public function nextMonthlyJobOccurances()
    {
        return $this->hasMany(MonthlyJobOccurance::class)->whereDate('date', Carbon::today()->addMonth()->startOfMonth());
    }


    public function pausedJobs()
    {
        return $this->hasMany(PausedJob::class);
    }


    public function jobDates()
    {
        return $this->hasMany(JobDate::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Accessors & Mutators
    |--------------------------------------------------------------------------
    */

    /**
     * Get the job's status
     *
     * @return string
     */
    public function getStatusAttribute($value)
    {
        return ucfirst($value);
    }

    /**
     * Get the job's location
     *
     * @return string
     */
    public function getLocationAttribute()
    {
        // Get an instance of the address
        $address = $this->address;
        // Build the location
        $location = $address->address_line_1;
        $location .= $address->address_line_2 ? ', ' . $address->address_line_2 : '';
        $location .= ' ' . $address->suburb . ' ' . $address->postcode;
        $location .= ', ' . $address->state . ' ' . $address->country;
        // Return the location name
        return $location;
    }

    /**
     * Get the job's canceled status
     *
     * @return string
     */
    public function getIsCancelledAttribute()
    {
        return $this->getOriginal('status') == 'cancelled' ? true : false;
    }

    /**
     * Get the job's on hold status
     *
     * @return string
     */
    public function getIsPausedAttribute()
    {
        return $this->getOriginal('status') == 'paused' ? true : false;
    }

    /**
     * Get the job's new status
     *
     * @return string
     */
    public function getIsNewAttribute()
    {
        return $this->getOriginal('status') == 'new' ? true : false;
    }

    /**
     * Get the job's active status
     *
     * @return string
     */
    public function getIsActiveAttribute()
    {
        return $this->getOriginal('status') == 'active' ? true : false;
    }

    /*
    |--------------------------------------------------------------------------
    | Local Scopes
    |--------------------------------------------------------------------------
    */

    /**
     * Load all required relationships with only necessary content.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeLoadRelations($query, $relations)
    {
        $relations = collect($relations)->values()->all();

        return $query->whereHas('records', function ($query) {
            $query->whereNotIn('status', ['active']);
        })->with($relations)->whereNull('deleted_at');
    }



    public function scopeIsNotCreditNote($query)
    {
        return $query->where(function ($q) {
            $q->whereNull('is_credit_note')
                ->orWhere('is_credit_note', false);
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Static & Helper Methods
    |--------------------------------------------------------------------------
    */

    /**
     * Activate this Job
     *
     * @return boolean
     */
    public function activate()
    {
        return $this->fill(['status' => 'active'])->save();
    }

    /**
     * Cancel this Job
     *
     * @return boolean
     */
    public function cancel()
    {
        return $this->fill(['status' => 'cancelled'])->save();
    }

    /**
     * Pause this Job
     *
     * @return boolean
     */
    public function pause()
    {
        return $this->fill(['status' => 'paused'])->save();
    }

    /**
     * Make an offer
     *
     * @return App\Models\Offer
     */
    public function makeOffer(array $data)
    {
        return Offer::create([
            'job_id' => $this->id,
            'vendor_id' => $data['vendor_id'],
        ]);
    }
    /**
     * Get next regional review Due. 3 months added.
     *
     * @return App\Models\Offer
     */
    public function nextRegionalReviewDue()
    {
        $regionReview = RegionalReview::where('job_id', $this->id)->orderBy('created_at', 'desc')->first();
        if (isset($regionReview->submit_date)) return Carbon::parse($regionReview->submit_date)->addMonths(3)->toDateString();
        if (isset($this->first_service_date)) return Carbon::parse($this->first_service_date)->addMonths(3)->format('Y-m-d');
        return Carbon::now()->addMonths(3)->format('Y-m-d');
    }

    /**
     *
     */
    public function getNextDueRecord()
    {
        // Get a collection of all the records related to the job
        $records = $this->records()->where('status', 'upcoming')->get();

        // Get the oldest incomplete record
        return $records->sortBy('due_date')->first();
    }


    public function jobType()
    {
        return $this->belongsTo('App\Models\JobType', 'job_type_id');
    }


    /**
     * Scopes
     */

    /**
     * Scope to add data exception for credit note type job
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeAllowableTypes(Builder $query)
    {
        if (Auth::user()->hasRole(['admin', 'owner', 'manager'])) {
            $creditNoteIds = JobType::where('type', 'Credit Note')->pluck('id');
            return $query->whereNotIn('job_type_id', $creditNoteIds);
        }

        return $query;
    }

    public function getJobFirstNameAttribute()
    {
        return trim(collect(explode(',', $this->name))->first());
    }

    public function getJobLastNameAttribute()
    {
        return trim(collect(explode(',', $this->name))->last());
    }
}
<?php

namespace App\Models;

use App\Captya\Filters\Filterable;
use App\Events\MissedJob;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Venturecraft\Revisionable\RevisionableTrait;
use Intervention\Image\Facades\Image;

class Record extends Model
{
    use Filterable, RevisionableTrait, SoftDeletes;
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'records';

    /**
     * Enable the storing of model creation as revision
     *
     * @var boolean
     */
    protected $revisionCreationsEnabled = true;

    protected $revisionEnabled = true;

    const MISSED    = 'missed';
    const OVERDUE   = 'overdue';
    const UPCOMING  = 'upcoming';
    const UPLOADED  = 'uploaded';
    const COMPLETE  = 'complete';
    const ACCEPTED  = 'accepted';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'job_id',
        'vendor_id',
        'subcontractor_id',
        'review_id',
        'due_date',
        'status',
        'complaint_status',
        'safety_status',
        'safety_comment',
        'notes',
        'issues',
        'price',
        'invoice_status',
        'date_complete',
        'upload_at',
        'aworka_slug'
    ];


    protected $dates = ['upload_at'];


    protected $events = [
        'saved' => MissedJob::class,
        'updated' => MissedJob::class,
    ];


    protected $appends = [
        'is_ignorable',
    ];

    /*
    |--------------------------------------------------------------------------
    | Eloquent Relationships
    |--------------------------------------------------------------------------
    */
    /**
     * Get the review record associated with the record.
     */
    public function review()
    {
        return $this->hasOne('App\Models\Review');
    }
    /**
     * Get the vendor that this record belongs to
     *
     * @return Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function vendor()
    {
        return $this->belongsTo('App\Models\Vendor');
    }

    /**
     * Get the subcontractor that this record belongs to
     *
     * @return Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function subcontractor()
    {
        return $this->belongsTo('App\Models\Subcontractor');
    }


    /**
     * Get the InvoiceJobRecord associated to this record
     *
     * @return Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function invoiceJobRecords()
    {
        return $this->hasMany('App\Models\InvoiceJobRecord');
    }


    /**
     * Get the job that this record belongs to
     *
     * @return Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function job()
    {
        return $this->belongsTo('App\Models\Job')->withTrashed();
    }


    public function photos()
    {
        return $this->morphMany(PhotoUpload::class, 'photoable');
    }


    public function getLatestTakenAtAttribute()
    {
        $latestPhoto = $this->photos()->orderBy('taken_at', 'desc')->first();
        return $latestPhoto ? $latestPhoto->taken_at : null;
    }


    public function vendorInvoiceJobRecords()
    {
        return $this->hasMany(VendorInvoiceJobRecord::class);
    }


    public function overdueRecords()
    {
        return $this->hasMany(OverdueRecord::class);
    }


    public function recordQueues()
    {
        return $this->hasMany(RecordQueue::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Accessors & Mutators
    |--------------------------------------------------------------------------
    */

    /**
     * Get the records image urls
     *
     * @param  string  $value
     * @return string
     */
    public function getImgUrlsAttribute($value)
    {
        if ($value == null) return null;
        return unserialize($value);
    }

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
     * Get the job's upcoming status
     *
     * @return string
     */
    public function getIsUpcomingAttribute()
    {
        return $this->getOriginal('status') == 'upcoming' ? true : false;
    }

    public function getIsAcceptedAttribute()
    {
        return strtolower($this->getOriginal('status')) == 'accepted' ? true : false;
    }

    /**
     * Get the job's overdue status
     *
     * @return string
     */
    public function getIsOverdueAttribute()
    {
        return $this->getOriginal('status') == 'overdue' ? true : false;
    }

    /**
     * Get the job's complete status
     *
     * @return string
     */
    public function getIsCompleteAttribute()
    {
        return $this->getOriginal('status') == 'complete' ? true : false;
    }

    /**
     * Get the job's cancelled status
     *
     * @return string
     */
    public function getIsCancelledAttribute()
    {
        return $this->getOriginal('status') == 'cancelled' ? true : false;
    }

    /**
     * Load all required relationships with only necessary content.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeLoadRelations($query, $relations)
    {
        return $query->with($relations);
    }


    public function reorientImage()
    {
        if ($this->signature_url && !$this->signature_reoriented) {
            $decodeUrl = urldecode($this->signature_url);
            $parsed = parse_url($decodeUrl);
            $extension = File::extension($parsed['path']);
            $file = Storage::disk('s3')->get($parsed['path']);
            $image = Image::make($file)->orientate()->encode($extension);
            if ($image) {
                // resave image if not oriented
                $path = 'public/' . $this->job->company_id . '/' . $this->job->entity_id . '/img_sign/oriented/' . '_' . \Carbon\Carbon::now()->toIso8601String() . '.jpg';
                // store
                Storage::disk('s3')->put($path, $image->getEncoded(), 'public');
                $this->signature_reoriented = true;
                $this->signature_url = Storage::disk('s3')->url($path);
                $this->save();

                return $this->signature_url;
            }
        }

        return $this->signature_url;
    }


    public function getIsIgnorableAttribute()
    {
        $completedDate = Carbon::parse($this->date_complete);
        $endOfCompletionMonth = $completedDate->copy()->endOfMonth();
        $endOfMonth = Carbon::today()->endOfMonth();

        /**
         * criteria:
         * today <= endOfCompletionMonth
         * completed date <= endOfMonth
         */
        if ($endOfCompletionMonth->gte(Carbon::today()) && $completedDate->lte($endOfMonth)) {
            $hasAbility = auth()->check() && auth()->user()->hasRole(['admin', 'owner']);
            if ($hasAbility) return true;
        }
        return false;
    }


    public function chatMessages()
    {
        return $this->hasMany(ChatMessage::class);
    }
}

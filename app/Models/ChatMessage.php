<?php

namespace App\Models;

use App\Models\Offer;
use App\Models\RegionalReview;
use App\Scopes\RoundScope;
use App\Captya\Filters\Filterable;
use App\Http\Services\JobTypesService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Venturecraft\Revisionable\RevisionableTrait;
use Carbon\Carbon;
use Mpociot\Firebase\SyncsWithFirebase;
use App\Events\SendNotification;


class ChatMessage extends Model
{
    use SoftDeletes, SyncsWithFirebase;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'chat_messages';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'vendor_user_id',
        'vendor_name',
        'reviewer_user_id',
        'reviewer_name',
        'sender',
        'record_id',
        'message',
        'dateTime',
    ];

    protected $visible = [
        'vendor_user_id',
        'vendor_name',
        'reviewer_user_id',
        'reviewer_name',
        'sender',
        'record_id',
        'message',
        'dateTime',
    ];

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
    public function vendorUser()
    {
        return $this->hasOne('App\Models\User', 'id', 'vendor_user_id');
    }

    /**
     * Get the regional reviews of this Job
     *
     * @return Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function reviewerUser()
    {
        return $this->hasOne('App\Models\User', 'id', 'reviewer_user_id');
    }
    /**
     * Get the regional reviews of this Job
     *
     * @return Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function record()
    {
        return $this->belongsTo('App\Models\Record');
    }

    /**
     * Get the user that this record belongs to
     *
     * @return Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function notifyVendor()
    {
        $user = $this->vendorUser;
        event(new SendNotification($user, ucwords($this->reviewer_name), $this->message));
    }
    /**
     * Get the user that this record belongs to
     *
     * @return Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function notifyReviewer()
    {
        $user = $this->reviewerUser;
        event(new SendNotification($user, ucwords($this->vendor_name), $this->message));
    }
}

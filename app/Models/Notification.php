<?php

namespace App\Models;

use App\Captya\Filters\Filterable;
use Illuminate\Database\Eloquent\Model;
use App\Scopes\VendorScope;
use App\Models\User;
use App\Events\SendNotification;

class Notification extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'notifications';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'recipient_id',
        'message',
        'read',
        'notification_type_id',
        'ref_id',
    ];
    /**
     * The hidden attributes.
     *
     * @var array
     */
    protected $hidden = [
        'updated_at',
        'deleted_at'
    ];

    /*
    |--------------------------------------------------------------------------
    | Eloquent Relationships
    |--------------------------------------------------------------------------
    */

    /**
     * Get the user that this record belongs to
     *
     * @return Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function recipient()
    {
        return $this->hasOne('App\Models\User', 'id' ,'recipient_id');
    }

    /**
     * Get the user that this record belongs to
     *
     * @return Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function refType()
    {
        return $this->hasOne('App\Models\NotificationType', 'id' ,'notification_type_id');
    }

    /**
     * Get the user that this record belongs to
     *
     * @return Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function notify()
    {
        $user = $this->recipient;
        event(new SendNotification($user, ucwords($this->refType->name), $this->message));
    }


}

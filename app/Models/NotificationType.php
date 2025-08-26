<?php

namespace App\Models;

use App\Captya\Filters\Filterable;
use Illuminate\Database\Eloquent\Model;
use App\Scopes\VendorScope;
use App\Models\User;
use Illuminate\Database\Eloquent\SoftDeletes;

class NotificationType extends Model
{
    use SoftDeletes;
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'notification_types';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'ref',
    ];

    /**
     * The hidden attributes
     *
     * @var array
     */
    protected $hidden = [
        'updated_at',
        'deleted_at',
        'created_at'
    ];
}

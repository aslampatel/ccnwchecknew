<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;


class Review extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'reviews';

    /**
     * The attributes that are mass assignable
     *
     * @var array
     */
    protected $fillable = [
        'reviewer_id',
        'reviewer_name',
        'record_id',
        'img_urls',
        'comments',
        'rating',
    ];

    /*
    |--------------------------------------------------------------------------
    | Eloquent Relationships
    |--------------------------------------------------------------------------
    */
    
    /**
     * Get the review who wrote this review
     *
     * @return Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function reviewer()
    {
        return $this->belongsTo('App\Models\Reviewer');
    }

    /**
     * Get the job that this review belongs to
     *
     * @return Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function record()
    {
        return $this->belongsTo('App\Models\Record');
    }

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
     * Get the records image urls
     *
     * @param  string  $value
     * @return string
     */
    public function getCreatedAtAttribute($value)
    {
        return Carbon::parse($value)->toDateString();
    }


    public function photos()
    {
        return $this->morphMany(PhotoUpload::class, 'photoable');
    }
}

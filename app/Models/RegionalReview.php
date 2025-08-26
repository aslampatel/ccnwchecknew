<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class RegionalReview extends Model
{
    use SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'regional_reviews';


    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'job_id',
        'user_id',
        'question_one',
        'question_two',
        'question_three',
        'question_four',
        'question_five',
        'answer_one',
        'answer_two',
        'answer_three',
        'answer_four',
        'answer_five',
        'img_urls',
        'submit_date',
    ];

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
        return unserialize($value);
    }


    public function photos()
    {
        return $this->morphMany(PhotoUpload::class, 'photoable');
    }
}

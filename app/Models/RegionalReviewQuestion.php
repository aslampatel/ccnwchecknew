<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class RegionalReviewQuestion extends Model
{
    use SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'regional_review_questions';


    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'org_id',
        'question_one',
        'question_two',
        'question_three',
        'question_four',
        'question_five',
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

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attachment extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'attachments';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'path',
        'url',
        'type',
        'notes',
        'uploadable_id',
        'uploadable_type',
    ];

    /**
     * Attachment validation rules
     *
     * @return array
     */
    public function rules()
    {
        return [
            'files' => 'required|max:20480',
            'notes' => 'nullable|sometimes'
        ];
    }

    /**
     * Attachment validation messages
     *
     * @return array
     */
    public function messages()
    {
        return [
            'files.file' => 'The attached files are not valid',
            'files.max' => 'Max file size is 20Mb'
        ];
    }

    /**
     * Get all of the owning uploadable models
     */
    public function attachable()
    {
        return $this->morphTo();
    }
}

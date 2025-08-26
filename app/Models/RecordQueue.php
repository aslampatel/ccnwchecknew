<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Venturecraft\Revisionable\RevisionableTrait;

class RecordQueue extends Model
{
    //
    use SoftDeletes, RevisionableTrait;

    protected $revisionEnabled = true;

    protected $fillable = [
        'record_id',
        'is_run',
        'create_record_at',
        'next_record',
    ];


    public function record(): BelongsTo
    {
        return $this->belongsTo(Record::class)->withTrashed();
    }
}

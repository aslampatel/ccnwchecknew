<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class QuoteReply extends Model
{
    
    use SoftDeletes;
    protected $table = "quotes_replies";
    protected $primaryKey = "id";
    protected $fillable = [
        
        'quote_id',
        'reply',
    ];
}

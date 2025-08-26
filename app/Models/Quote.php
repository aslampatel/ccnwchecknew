<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Quote extends Model
{
    //
    use SoftDeletes;
    protected $table = "quotes";
    protected $primaryKey = "id";
    protected $fillable = [
        'name',
        'message',
        'subject',
        'email',
        "filepath",
        "is_processed"
    ];


    public function replies(){
        return $this->hasMany("App\Models\QuoteReply", "quote_id");
    }
}

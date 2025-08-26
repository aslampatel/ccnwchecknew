<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RefreshToken extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'oauth_refresh_tokens';

    /*
    |--------------------------------------------------------------------------
    | Eloquent Relationships
    |--------------------------------------------------------------------------
    */

    /**
     * Get the access token belonging to this refresh token
     *
     * @return Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function accessToken()
    {
        return $this->hasOne('App\Models\AccessToken');
    }
}

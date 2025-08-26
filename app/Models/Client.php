<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;
use Venturecraft\Revisionable\RevisionableTrait;

class Client extends Model
{
    use SoftDeletes, RevisionableTrait, Notifiable;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'clients';

    /**
     * Enable the storing of model creation as revision
     *
     * @var boolean
     */
    protected $revisionCreationsEnabled = true;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'company_id',
        'name',
        'slug',
        'abn',
        'is_active',
        'address_id',
        'acc_email',
        'invoice_terms',
        'pos',
        'auto_invoice',
        'aworka_slug',
        'xero_contact_id',
        'has_seperate_invoice',
        'send_csv',
        'send_pdf'
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'is_active' => 'boolean',
        'send_csv'  => 'boolean',
        'send_pdf'  => 'boolean',
    ];

    /**
     * Client validation rules
     *
     * @return array
     */
    public function rules()
    {
        return [
            'client.name'            => 'required|string|max:255',
            'client.slug'            => ['nullable', 'unique:clients,slug']
        ];
    }

    /**
     * Client validation messages
     *
     * @return array
     */
    public function messages()
    {
        return [
            'client.name.required' => 'Please give your client a name',
            'client.name.string'   => 'Please make sure the client name is a valid string',
            'client.name.max'      => 'The client name can\'t exceed 255 characters',
            'client.slug.unique'   => 'Please provide a unique Slug'
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Eloquent Relationships
    |--------------------------------------------------------------------------
    */

    /**
     * Get the application users that belong to this client
     *
     * @return Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function users()
    {
        return $this->belongsToMany('App\Models\User')->withPivot('is_active');
    }

    /**
     * Get the company that this client belongs to
     *
     * @return Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function company()
    {
        return $this->belongsTo('App\Models\Company');
    }

    /**
     * Get the address of this client
     *
     * @return Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function address()
    {
        return $this->belongsTo('App\Models\Address');
    }

    /**
     * The entities belonging to this client
     *
     * @return Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function entities()
    {
        return $this->hasMany('App\Models\Entity');
    }

    /**
     * Get all of the client's uploads
     */
    public function attachments()
    {
        return $this->morphMany('App\Models\Attachment', 'attachable');
    }

    /**
     * Get the invitations sent out for this client
     *
     * @return Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function invites()
    {
        return $this->belongsToMany('App\Models\Invite');
    }


    /**
     * Get all the client users belonging to this client
     *
     * @return Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function clientUsers()
    {
        return $this->hasMany('App\Models\ClientUser');
    }


    public function cpiEmail()
    {
        return $this->hasOne(CpiEmail::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Local Scopes
    |--------------------------------------------------------------------------
    */

    /**
     * Get the users associated with this client based on a role
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param  Array $roleName
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeWithUsersByRole($query, array $roleName)
    {
        $query->with(['users' => function ($query) use ($roleName) {
            $query->with('roles')
                ->whereHas('roles', function ($query) use ($roleName) {
                    $query->whereIn('name', $roleName);
                });
        }]);
    }

    /**
     * Get the entities associated with this company based on a specified ID
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param  Array $ids
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeWithEntitiesById($query, array $ids)
    {
        $query->with(['entities' => function ($query) use ($ids) {
            $query->whereIn('id', $ids);
        }]);
    }

    /*
    |--------------------------------------------------------------------------
    | Accessors & Mutators
    |--------------------------------------------------------------------------
    */

    /**
     * Get the client's status.
     *
     * @param  string  $value
     * @return string
     */
    public function getIsActiveAttribute($value)
    {
        return $value ? 'Active' : 'Inactive';
    }

    /*
    |--------------------------------------------------------------------------
    | Static & Helper Methods
    |--------------------------------------------------------------------------
    */

    /**
     * Activate this Client
     *
     * @return boolean
     */
    public function activate()
    {
        return $this->fill(['is_active' => TRUE])->save();
    }

    /**
     * Deactivate this Client
     *
     * @return boolean
     */
    public function deactivate()
    {
        return $this->fill(['is_active' => FALSE])->save();
    }
}

<?php

namespace App\Captya\Transformers;

class UserTransformer extends Transformer
{
    /**
     * Resource name of the json object.
     *
     * @var string
     */
    protected $resourceName = 'user';

    /**
     * The possible relationships that could be eager loaded.
     *
     * @var array
     */
    protected $relationships = [
        'roles'  => 'roles',
        'vendor' => 'vendor',
        'companies' => 'companies',
    ];

    /**
     * Apply the transformation.
     *
     * @param $data
     * @return mixed
     */
    public function transform($data)
    {
        $this->transformed = [
            'first_name' => $data->first_name,
            'last_name'  => $data->last_name,
            'email'      => $data->email,
            'phone'      => $data->phone,
        ];

        // Apply any required embeds
        $this->applyEmbeds($data);

        // Return the transformed response
        return $this->transformed;
    }

    /**
     * Embed the roles relationship.
     *
     * @param $data
     * @return mixed
     */
    public function embedRoles($data)
    {
        $this->transformed = $this->transformed + [
            'roles' => $data->roles->map(function ($role) {
                return (new RoleTransformer)->transform($role);
            })
        ];
    }

    /**
     * Embed the vendor relationship.
     *
     * @param $data
     * @return mixed
     */
    public function embedVendor($data)
    {
        $this->transformed = $this->transformed + [
            'vendor' => (new VendorTransformer)->transform($data->vendor)
        ];
    }

    /**
     * Embed the company relationship.
     *
     * @param App\Transformers\CompanyTransformer
     * @param $data
     * @return mixed
     */
    public function embedCompanies($data)
    {
        $this->transformed = $this->transformed + [
            'companies' => $data->companies->map(function ($company) {
                return (new CompanyTransformer)->transform($company);
            })
        ];
    }
}

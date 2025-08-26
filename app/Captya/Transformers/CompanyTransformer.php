<?php

namespace App\Captya\Transformers;

use App\Http\Services\CountryService;
use App\Http\Services\CurrencyService;

class CompanyTransformer extends Transformer
{
    /**
     * Resource name of the json object.
     *
     * @var string
     */
    protected $resourceName = 'company';

    /**
     * The possible relationships that could be eager loaded.
     *
     * @var array
     */
    protected $relationships = [
        'users'          => 'users',
        'organisation'   => 'organisation',
        'address'        => 'address',
        'clients'        => 'clients',
        'rounds'         => 'round',
        'jobs'           => 'jobs',
        'vendors'        => 'vendors',
        'frequencyRules' => 'rules',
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
            'id'                     => $data->id,
            'name'                   => $data->name,
            'country_of_operation'   => $data->country,
            'currency'               => $data->currency,
            'abn'                    => $data->abn
        ];

        // Apply any required embeds
        $this->applyEmbeds($data);

        // Return the transformed response
        return $this->transformed;
    }


    /**
     * Embed the users relationship.
     *
     * @param $data
     * @return mixed
     */
    public function embedUsers($data)
    {
        $this->transformed = $this->transformed + [
            'users' => $data->users->map(function ($user) {
                return (new UserTransformer)->transform($user);
            })
        ];
    }

    /**
     * Embed the address relationship.
     *
     * @param App\Transformers\AddressTransformer
     * @param $data
     * @return mixed
     */
    public function embedAddress($data)
    {
        $this->transformed = $this->transformed + [
            'address' => (new AddressTransformer)->transform($data->address)
        ];
    }

    /**
     * Embed the company relationship.
     *
     * @param App\Transformers\CompanyTransformer
     * @param $data
     * @return mixed
     */
    public function embedCompany($data)
    {
        $this->transformed = $this->transformed + [
            'company' => (new CompanyTransformer)->transform($data->company)
        ];
    }

    /**
     * Embed the jobs relationship.
     *
     * @param App\Transformers\JobTransformer
     * @param $data
     * @return mixed
     */
    public function embedJobs($data)
    {
        $this->transformed = $this->transformed + [
            'jobs' => $data->jobs->map(function ($job) {
                return (new JobTransformer)->transform($job);
            })
        ];
    }

    /**
     * Embed the vendor relationship.
     *
     * @param App\Transformers\LabelTransformer
     * @param $data
     * @return mixed
     */
    public function embedVendor($data)
    {
        $this->transformed = $this->transformed + [
            'label' => (new LabelTransformer)->transform($data->label)
        ];
    }
}

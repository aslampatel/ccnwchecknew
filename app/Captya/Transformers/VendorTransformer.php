<?php

namespace App\Captya\Transformers;

class VendorTransformer extends Transformer
{
    /**
     * Resource name of the json object.
     *
     * @var string
     */
    protected $resourceName = 'vendor';

    /**
     * The possible relationships that could be eager loaded.
     *
     * @var array
     */
    protected $relationships = [
        'address' => 'address',
        'user'    => 'user',
        'company' => 'company',
        'rounds'  => 'rounds',
        'jobs'    => 'jobs',
        'offers'  => 'offers',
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
            'id'        => $data->id,
            'is_active' => $data->is_active,
            'company'   => (new CompanyTransformer)->transform($data->company)
        ];

        // Apply any required embeds
        $this->applyEmbeds($data);

        // Return the transformed response
        return $this->transformed;
    }

    /**
     * Embed the address relationship.
     *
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
     * Embed the user relationship.
     *
     * @param $data
     * @return mixed
     */
    public function embedUser($data)
    {
        $this->transformed = $this->transformed + [
            'user' => (new UserTransformer)->transform($data->user)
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
     * Embed the rounds relationship.
     *
     * @param $data
     * @return mixed
     */
    public function embedRounds($data)
    {
        $this->transformed = $this->transformed + [
            'rounds' => $data->rounds->map(function($round) {
                return (new RoundTransformer)->transform($round);
            })
        ];
    }

    /**
     * Embed the jobs relationship.
     *
     * @param $data
     * @return mixed
     */
    public function embedJobs($data)
    {
        $this->transformed = $this->transformed + [
            'jobs' => $data->jobs->map(function($job) {
                return (new JobTransformer)->transform($job);
            })
        ];
    }

    /**
     * Embed the offers relationship.
     *
     * @param $data
     * @return mixed
     */
    public function embedOffers($data)
    {
        $this->transformed = $this->transformed + [
            'offers' => $data->offers->map(function($offer) {
                return (new OfferTransformer)->transform($offer);
            })
        ];
    }
}

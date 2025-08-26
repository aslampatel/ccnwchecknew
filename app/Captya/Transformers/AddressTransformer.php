<?php

namespace App\Captya\Transformers;

use App\Http\Services\CountryService;

class AddressTransformer extends Transformer
{
    /**
     * Resource name of the json object.
     *
     * @var string
     */
    protected $resourceName = 'address';

    /**
     * The possible relationships that could be eager loaded.
     *
     * @var array
     */
    protected $relationships = [];

    /**
     * Apply the transformation.
     *
     * @param $data
     * @return mixed
     */
    public function transform($data)
    {
        $this->transformed = [
            'address_line_1'    => $data->address_line_1,
            'address_line_2'    => $data->address_line_2,

            'suburb'            => $data->suburb,
            'postcode'          => $data->postcode,
            'state'             => $data->state,
            'country'           => $data->country,
            'address_payload'   => $data->address_payload,
            'address_hash_id'   => $data->address_hash_id,
        ];

        // Apply any required embeds
        $this->applyEmbeds($data);

        // Return the transformed response
        return $this->transformed;
    }
}

<?php

namespace App\Captya\Transformers;

use App\Models\Job;
use App\Services\Job\TranslateRuleService;

class MisedJobTransformer extends Transformer
{
    /**
     * Resource name of the json object.
     *
     * @var string
     */
    protected $resourceName = 'job';

    /**
     * The possible relationships that could be eager loaded.
     *
     * @var array
     */
    protected $relationships = [
        'address'       => 'address',
        'company'       => 'company',
        'entity'        => 'entity',
        'activeRule'    => 'rule',
        'round'         => 'round',
        'records'       => 'records',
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
            'id'                    => $data->id,
            'name'                  => $data->name,
            'price'                 => $data->price,
            'type'                  => $data->type,
            'status'                => $data->status,
            'notes'                 => $data->notes,
            'vendor_sort_id'        => $data->vendor_sort_id,
            'subcontractor_sort_id' => $data->subcontractor_sort_id,
            'round_id'              => $data->round_id,
            'store_code'            => $data->store_code,
            'use_fixed_price'       => $data->use_fixed_price,
            'fixed_price'           => $data->fixed_price,
            'auto_complete'         => $data->auto_complete,
            'is_credit_note'        => $data->is_credit_note,
        ];

        // Apply any required embeds
        $this->applyEmbeds($data);
        $this->embedRule($data);
        // $this->embedRecords($data);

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
     * Embed the company relationship.
     *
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
     * Embed the entity relationship.
     *
     * @param $data
     * @return mixed
     */
    public function embedEntity($data)
    {
        $this->transformed = $this->transformed + [
            'entity' => (new EntityTransformer)->transform($data->entity)
        ];
    }

    /**
     * Embed the frequecy rule relationship.
     *
     * @param $data
     * @return mixed
     */
    public function embedRule($data)
    {
        $this->transformed = $this->transformed + [
            'rule' => $data->activeRule->map(function ($rule) use ($data) {
                $rule->rule_string =  (new TranslateRuleService)->getText($rule, $data);
                return $rule;
            })
        ];
    }

    /**
     * Embed the round relationship.
     *
     * @param $data
     * @return mixed
     */
    public function embedRound($data)
    {
        $this->transformed = $this->transformed + [
            'round' => (new RoundTransformer)->transform($data->round)
        ];
    }

    /**
     * Embed the records relationship.
     *
     * @param $data
     * @return mixed
     */
    public function embedRecords($data)
    {
        $this->transformed = $this->transformed + [
            'records' => $data->missedRecords->map(function ($record) {
                return (new RecordTransformer)->transform($record);
            })
        ];
    }
}

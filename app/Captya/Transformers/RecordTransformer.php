<?php

namespace App\Captya\Transformers;

use App\Models\User;
use Carbon\Carbon;

class RecordTransformer extends Transformer
{
    /**
     * Resource name of the json object.
     *
     * @var string
     */
    protected $resourceName = 'record';

    /**
     * The possible relationships that could be eager loaded.
     *
     * @var array
     */
    protected $relationships = [
        'vendor' => 'vendor',
        'subcontractor' => 'subcontractor'
    ];

    /**
     * Apply the transformation.
     *
     * @param $data
     * @return mixed
     */
    public function transform($data)
    {
        $latestTakenAt = $data->getLatestTakenAtAttribute();

        $this->transformed = [
            'id' => $data->id,
            'due_date' => $data->due_date,
            'price' => $data->price,
            'status' => $data->status,
            'notes' => $data->notes,
            'issues' => $data->issues,
            'img_urls' => $data->img_urls,
            'invoice_status' => $data->invoice_status,
            'date_complete' => $data->date_complete,
            'upload_at' => $latestTakenAt ? Carbon::parse($latestTakenAt) : null, // use latest photos taken_at
            'signature_url' => $data->signature_url,
            'vendor'        => $data->vendor,
            'vendor_name'   => $data->vendor ? User::find($data->vendor->user_id)->full_name() : 'None'
        ];

        // Apply any required embeds
        $this->applyEmbeds($data);

        // Return the transformed response
        return $this->transformed;
    }
}

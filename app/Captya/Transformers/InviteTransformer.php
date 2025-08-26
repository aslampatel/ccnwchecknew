<?php

namespace App\Captya\Transformers;

class InviteTransformer extends Transformer
{
    /**
     * Resource name of the json object.
     *
     * @var string
     */
    protected $resourceName = 'invite';

    /**
     * The possible relationships that could be eager loaded.
     *
     * @var array
     */
    protected $relationships = [
        'role' => 'role',
        'user' => 'user',
        'company' => 'company',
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
            'id'          => $data->id,
            'token'       => $data->token,
            'email'       => $data->email,
            'message'     => $data->message,
            'accepted_at' => $data->getOriginal('accepted_at'),
        ];

        // Apply any required embeds
        $this->applyEmbeds($data);
        // Return the transformed response
        return $this->transformed;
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
     * Embed the role relationship.
     *
     * @param $data
     * @return mixed
     */
    public function embedRole($data)
    {
        $this->transformed = $this->transformed + [
            'role' => (new RoleTransformer)->transform($data->role)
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
            'role' => (new CompanyTransformer)->transform($data->role)
        ];
    }
}

<?php

namespace App\Captya\Transformers;

class RoleTransformer extends Transformer
{
    /**
     * Resource name of the json object.
     *
     * @var string
     */
    protected $resourceName = 'role';

    /**
     * The possible relationships that could be eager loaded.
     *
     * @var array
     */
    protected $relationships = [
        'users' => 'users',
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
            'name'         => $data->name,
            'display_name' => $data->display_name,
            'description'  => $data->description,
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
            'users' => $data->users->map(function($user) {
                return (new UserTransformer)->transform($user);
            })
        ];
    }
}

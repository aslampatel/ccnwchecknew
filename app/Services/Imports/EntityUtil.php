<?php

namespace App\Services\Imports;

use App\Models\Address;
use App\Models\Client;
use App\Models\Entity;
use App\Services\Aworka\Models\LuxotticaModel;

class EntityUtil
{
    protected $client;

    public function __construct(Client $client)
    {
        $this->client = $client;
    }

    public function findOrCreate(LuxotticaModel $model): Entity
    {
        $ent_name = trim($model->getEntity());
        $entity = Entity::where('name', 'like', "%{$ent_name}%")->first();

        if (!$entity) {
            $entityAddress = Address::create($this->client->address->toArray()); // seperate address object then client
            $entity = Entity::create([
                'name' => $ent_name,
                'address_id' => $entityAddress->id,
                'client_id' => $this->client->id,
            ]);
        }

        return $entity;
    }
}

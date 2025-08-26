<?php

namespace App\Services\CsvSchedule\Models;

use JsonSerializable;
use Illuminate\Contracts\Support\Jsonable;
use Illuminate\Contracts\Support\Arrayable;

abstract class BaseModel implements Jsonable, JsonSerializable, Arrayable
{
    /**
     * @var array
     */
    protected $data;

    /**
     * An array of the elements that are arrayable and therefore should be
     * included in the models array form.
     * @var array
     */
    protected $arrayable;

    public function __construct(array $data = [])
    {
        $this->data = $data;
    }



    public function getArrayable(): array
    {
        return $this->arrayable;
    }


    /**
     * Convert the object into something JSON serializable.
     *
     * @return array
     */
    public function toJson($options = 0)
    {
        $json = json_encode($this->jsonSerialize(), $options);

        return $json;
    }

    /**
     * Convert the object into something JSON serializable.
     *
     * @return array
     */
    public function jsonSerialize()
    {
        return $this->toArray();
    }

    /**
     * Get the Model in array form for the appropriate elements.
     *
     * @return array
     */
    public function toArray()
    {
        $arr = [];
        foreach ($this->arrayable as $key => $arrayIndex) {

            $arr[$key] = $this->{$arrayIndex};
        }

        return $arr;
    }
}

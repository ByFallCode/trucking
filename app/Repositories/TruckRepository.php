<?php

namespace App\Repositories;

use App\Models\Truck;
use App\Repositories\BaseRepository;

/**
 * Class TruckRepository
 * @package App\Repositories
 * @version January 25, 2022, 10:12 pm UTC
*/

class TruckRepository extends BaseRepository
{
    /**
     * @var array
     */
    protected $fieldSearchable = [
        'truckNumber',
        'truckName',
        'vinNumber',
        'licensePlate',
        'miles',
        'user_created',
        'user_modified'
    ];

    /**
     * Return searchable fields
     *
     * @return array
     */
    public function getFieldsSearchable()
    {
        return $this->fieldSearchable;
    }

    /**
     * Configure the Model
     **/
    public function model()
    {
        return Truck::class;
    }
}

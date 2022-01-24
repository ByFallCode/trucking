<?php

namespace App\Repositories;

use App\Models\Load;
use App\Repositories\BaseRepository;

/**
 * Class LoadRepository
 * @package App\Repositories
 * @version January 23, 2022, 12:12 am UTC
*/

class LoadRepository extends BaseRepository
{
    /**
     * @var array
     */
    protected $fieldSearchable = [
        'loadNumber',
        'loadType',
        'shipper_id',
        'driver_id',
        'trailerNumber',
        'timeIn',
        'pickFrom_id',
        'pickDate',
        'destination_id',
        'truck_id',
        'timeOut',
        'dropDate',
        'rate',
        'miles',
        'paymentMethod',
        'amount',
        'total',
        'paid',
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
        return Load::class;
    }
}

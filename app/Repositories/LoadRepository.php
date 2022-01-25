<?php

namespace App\Repositories;

use App\Models\Load;
use App\Repositories\BaseRepository;

/**
 * Class LoadRepository
 * @package App\Repositories
 * @version January 25, 2022, 10:10 pm UTC
*/

class LoadRepository extends BaseRepository
{
    /**
     * @var array
     */
    protected $fieldSearchable = [
        'loadNumber',
        'shipper_id',
        'driver_id',
        'truck_id',
        'trailerNumber',
        'pickFrom_id',
        'PF_timeIn',
        'PF_timeOut',
        'PF_pickDate',
        'destination_id',
        'D_timeIn',
        'D_timeOut',
        'D_dropDate',
        'rate',
        'miles',
        'paid',
        'notes',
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

<?php

namespace App\Repositories;

use App\Models\Shipper;
use App\Repositories\BaseRepository;

/**
 * Class ShipperRepository
 * @package App\Repositories
 * @version January 21, 2022, 10:16 pm UTC
*/

class ShipperRepository extends BaseRepository
{
    /**
     * @var array
     */
    protected $fieldSearchable = [
        'customerName',
        'adresse',
        'city',
        'zip',
        'state',
        'country',
        'telephone',
        'email',
        'mc',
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
        return Shipper::class;
    }
}

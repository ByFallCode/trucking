<?php

namespace App\Repositories;

use App\Models\CarrierPay;
use App\Repositories\BaseRepository;

/**
 * Class CarrierPayRepository
 * @package App\Repositories
 * @version January 31, 2022, 8:21 pm UTC
*/

class CarrierPayRepository extends BaseRepository
{
    /**
     * @var array
     */
    protected $fieldSearchable = [
        'carrier_id',
        'paymentType',
        'amount',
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
        return CarrierPay::class;
    }
}

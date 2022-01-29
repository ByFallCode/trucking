<?php

namespace App\Repositories;

use App\Models\DriverPay;
use App\Repositories\BaseRepository;

/**
 * Class DriverPayRepository
 * @package App\Repositories
 * @version January 29, 2022, 10:26 pm UTC
*/

class DriverPayRepository extends BaseRepository
{
    /**
     * @var array
     */
    protected $fieldSearchable = [
        'load_id',
        'paymentMethod',
        'amount',
        'trailerPay',
        'fuel',
        'advance',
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
        return DriverPay::class;
    }
}

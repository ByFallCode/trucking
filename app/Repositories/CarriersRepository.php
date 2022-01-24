<?php

namespace App\Repositories;

use App\Models\Carriers;
use App\Repositories\BaseRepository;

/**
 * Class CarriersRepository
 * @package App\Repositories
 * @version January 21, 2022, 10:10 pm UTC
*/

class CarriersRepository extends BaseRepository
{
    /**
     * @var array
     */
    protected $fieldSearchable = [
        'name',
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
        return Carriers::class;
    }
}

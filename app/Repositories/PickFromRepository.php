<?php

namespace App\Repositories;

use App\Models\PickFrom;
use App\Repositories\BaseRepository;

/**
 * Class PickFromRepository
 * @package App\Repositories
 * @version January 21, 2022, 9:39 pm UTC
*/

class PickFromRepository extends BaseRepository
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
        return PickFrom::class;
    }
}

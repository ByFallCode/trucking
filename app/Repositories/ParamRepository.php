<?php

namespace App\Repositories;

use App\Models\Param;
use App\Repositories\BaseRepository;

/**
 * Class ParamRepository
 * @package App\Repositories
 * @version January 29, 2022, 10:50 pm UTC
*/

class ParamRepository extends BaseRepository
{
    /**
     * @var array
     */
    protected $fieldSearchable = [
        'name',
        'value',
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
        return Param::class;
    }
}

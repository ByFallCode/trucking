<?php

namespace App\Repositories;

use App\Models\Load;
use App\Repositories\BaseRepository;

/**
 * Class LoadRepository
 * @package App\Repositories
 * @version January 18, 2022, 3:23 pm UTC
*/

class LoadRepository extends BaseRepository
{
    /**
     * @var array
     */
    protected $fieldSearchable = [
        'code',
        'description',
        'date'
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

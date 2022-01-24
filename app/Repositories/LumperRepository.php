<?php

namespace App\Repositories;

use App\Models\Lumper;
use App\Repositories\BaseRepository;

/**
 * Class LumperRepository
 * @package App\Repositories
 * @version January 23, 2022, 10:01 pm UTC
*/

class LumperRepository extends BaseRepository
{
    /**
     * @var array
     */
    protected $fieldSearchable = [
        'load_id',
        'lumper',
        'repair',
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
        return Lumper::class;
    }
}

<?php

namespace App\Repositories;

use App\Models\Destination;
use App\Repositories\BaseRepository;

/**
 * Class DestinationRepository
 * @package App\Repositories
 * @version January 21, 2022, 9:57 pm UTC
*/

class DestinationRepository extends BaseRepository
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
        return Destination::class;
    }
}

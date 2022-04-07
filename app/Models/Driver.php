<?php

namespace App\Models;

use Eloquent as Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * Class Driver
 * @package App\Models
 * @version January 25, 2022, 10:12 pm UTC
 *
 * @property \App\Models\Truck $truck
 * @property \Illuminate\Database\Eloquent\Collection $loads
 * @property \Illuminate\Database\Eloquent\Collection $penalities
 * @property \Illuminate\Database\Eloquent\Collection $stocks
 * @property string $firstName
 * @property string $lastName
 * @property string $telephone
 * @property string $email
 * @property integer $truck_id
 * @property string $fuelCard
 * @property string $notes
 * @property integer $user_created
 * @property integer $user_modified
 */
class Driver extends Model
{
    use SoftDeletes;

    use HasFactory;

    public $table = 'drivers';

    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';


    protected $dates = ['deleted_at'];



    public $fillable = [
        'firstName',
        'lastName',
        'telephone',
        'email',
        'truck_id',
        'fuelCard',
        'notes',
        'driverLicense',
        'SSC',
        'medicalCard',
        'MVR',
        'user_created',
        'user_modified'
    ];

    /**
     * The attributes that should be casted to native types.
     *
     * @var array
     */
    protected $casts = [
        'id' => 'integer',
        'firstName' => 'string',
        'lastName' => 'string',
        'telephone' => 'string',
        'email' => 'string',
        'truck_id' => 'integer',
        'fuelCard' => 'string',
        'notes' => 'string',
        'user_created' => 'integer',
        'user_modified' => 'integer'
    ];

    /**
     * Validation rules
     *
     * @var array
     */
    public static $rules = [
        'firstName' => 'required|string|max:55',
        'lastName' => 'required|string|max:55',
        'telephone' => 'required|string|max:55',
        'email' => 'required|string|max:55',
        'truck_id' => 'nullable',
        'fuelCard' => 'required|string|max:55',
        'notes' => 'nullable|string',
        'user_created' => 'nullable',
        'user_modified' => 'nullable',
        'created_at' => 'nullable',
        'updated_at' => 'nullable',
        'deleted_at' => 'nullable'
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     **/
    public function truck()
    {
        return $this->belongsTo(\App\Models\Truck::class, 'truck_id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     **/
    public function loads()
    {
        return $this->hasMany(\App\Models\Load::class, 'driver_id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     **/
    public function penalities()
    {
        return $this->hasMany(\App\Models\Penality::class, 'driver_id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     **/
    public function stocks()
    {
        return $this->hasMany(\App\Models\Stock::class, 'driver_id');
    }
}

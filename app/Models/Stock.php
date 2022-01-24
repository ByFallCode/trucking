<?php

namespace App\Models;

use Eloquent as Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Auth;

/**
 * Class Stock
 * @package App\Models
 * @version January 23, 2022, 7:29 pm UTC
 *
 * @property \App\Models\Destination $destination
 * @property \App\Models\Driver $driver
 * @property \App\Models\PickFrom $pickfrom
 * @property \App\Models\Shipper $shipper
 * @property string $loadType
 * @property string $loadNumber
 * @property integer $driver_id
 * @property integer $shipper_id
 * @property string $timeIn
 * @property integer $pickFrom_id
 * @property integer $destination_id
 * @property string $pickDate
 * @property boolean $state
 * @property integer $user_created
 * @property integer $user_modified
 */
class Stock extends Model
{
    use SoftDeletes;

    use HasFactory;

    public $table = 'stocks';

    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';


    protected $dates = ['deleted_at'];



    public $fillable = [
        'loadType',
        'loadNumber',
        'driver_id',
        'shipper_id',
        'timeIn',
        'pickFrom_id',
        'destination_id',
        'pickDate',
        'state',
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
        'loadType' => 'string',
        'loadNumber' => 'string',
        'driver_id' => 'integer',
        'shipper_id' => 'integer',
        'timeIn' => 'string',
        'pickFrom_id' => 'integer',
        'destination_id' => 'integer',
        'pickDate' => 'date',
        'state' => 'boolean',
        'user_created' => 'integer',
        'user_modified' => 'integer'
    ];

    /**
     * Validation rules
     *
     * @var array
     */
    public static $rules = [
        'loadType' => 'required|string',
        'loadNumber' => 'required|string|max:55',
        'driver_id' => 'nullable',
        'shipper_id' => 'nullable',
        'timeIn' => 'required|string|max:10',
        'pickFrom_id' => 'nullable',
        'destination_id' => 'nullable',
        'pickDate' => 'required',
        'state' => 'nullable|boolean',
        'user_created' => 'nullable',
        'user_modified' => 'nullable',
        'created_at' => 'nullable',
        'updated_at' => 'nullable',
        'deleted_at' => 'nullable'
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     **/
    public function destination()
    {
        return $this->belongsTo(\App\Models\Destination::class, 'destination_id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     **/
    public function driver()
    {
        return $this->belongsTo(\App\Models\Driver::class, 'driver_id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     **/
    public function pickfrom()
    {
        return $this->belongsTo(\App\Models\PickFrom::class, 'pickFrom_id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     **/
    public function shipper()
    {
        return $this->belongsTo(\App\Models\Shipper::class, 'shipper_id');
    }

    public function created_by(){
        return $this->belongsTo(User::class,'user_created');
    }

    public function updated_by(){
        return $this->belongsTo(User::class,'user_modified');
    }

    public static function boot()
    {
        parent::boot();

        static::creating(function($entity)
        {
            $entity->user_created = Auth::user()->id ?? null;
            $entity->user_modified = Auth::user()->id ?? null;
        });

        static::updating(function($entity)
        {
            $entity->user_modified = Auth::user()->id ?? null;
        });
    }
}

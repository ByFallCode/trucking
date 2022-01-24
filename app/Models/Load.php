<?php

namespace App\Models;

use Eloquent as Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Auth;

/**
 * Class Load
 * @package App\Models
 * @version January 23, 2022, 12:12 am UTC
 *
 * @property \App\Models\Destination $destination
 * @property \App\Models\Driver $driver
 * @property \App\Models\PickFrom $pickfrom
 * @property \App\Models\Shipper $shipper
 * @property \App\Models\Truck $truck
 * @property \Illuminate\Database\Eloquent\Collection $loadDepenses
 * @property \Illuminate\Database\Eloquent\Collection $lumpers
 * @property \Illuminate\Database\Eloquent\Collection $penalities
 * @property string $loadNumber
 * @property string $loadType
 * @property integer $shipper_id
 * @property integer $driver_id
 * @property string $trailerNumber
 * @property string $timeIn
 * @property integer $pickFrom_id
 * @property string $pickDate
 * @property integer $destination_id
 * @property integer $truck_id
 * @property string $timeOut
 * @property string $dropDate
 * @property number $rate
 * @property number $miles
 * @property string $paymentMethod
 * @property number $amount
 * @property number $total
 * @property boolean $paid
 * @property integer $user_created
 * @property integer $user_modified
 */
class Load extends Model
{
    use SoftDeletes;

    use HasFactory;

    public $table = 'loads';

    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';


    protected $dates = ['deleted_at'];



    public $fillable = [
        'loadNumber',
        'loadType',
        'shipper_id',
        'driver_id',
        'trailerNumber',
        'timeIn',
        'pickFrom_id',
        'pickDate',
        'destination_id',
        'truck_id',
        'timeOut',
        'dropDate',
        'rate',
        'miles',
        'paymentMethod',
        'amount',
        'total',
        'paid',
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
        'loadNumber' => 'string',
        'loadType' => 'string',
        'shipper_id' => 'integer',
        'driver_id' => 'integer',
        'trailerNumber' => 'string',
        'timeIn' => 'string',
        'pickFrom_id' => 'integer',
        'pickDate' => 'date',
        'destination_id' => 'integer',
        'truck_id' => 'integer',
        'timeOut' => 'string',
        'dropDate' => 'date',
        'rate' => 'float',
        'miles' => 'float',
        'paymentMethod' => 'string',
        'amount' => 'float',
        'total' => 'float',
        'paid' => 'boolean',
        'user_created' => 'integer',
        'user_modified' => 'integer'
    ];

    /**
     * Validation rules
     *
     * @var array
     */
    public static $rules = [
        'loadNumber' => 'required|string|max:55',
        'loadType' => 'required|string',
        'shipper_id' => 'nullable',
        'driver_id' => 'nullable',
        'trailerNumber' => 'required|string|max:55',
        'timeIn' => 'required|string|max:10',
        'pickFrom_id' => 'nullable',
        'pickDate' => 'required',
        'destination_id' => 'nullable',
        'truck_id' => 'nullable',
        'timeOut' => 'required|string|max:255',
        'dropDate' => 'required',
        'rate' => 'required|numeric',
        'miles' => 'required|numeric',
        'paymentMethod' => 'required|string',
        'amount' => 'required|numeric',
        'total' => 'required|numeric',
        'paid' => 'required|boolean',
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
    public function loadDepenses()
    {
        return $this->hasMany(\App\Models\LoadDepense::class, 'load_id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     **/
    public function lumpers()
    {
        return $this->hasMany(\App\Models\Lumper::class, 'load_id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     **/
    public function penalities()
    {
        return $this->hasMany(\App\Models\Penality::class, 'load_id');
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

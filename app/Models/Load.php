<?php

namespace App\Models;

use Eloquent as Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Auth;

/**
 * Class Load
 * @package App\Models
 * @version January 25, 2022, 10:10 pm UTC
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
 * @property integer $shipper_id
 * @property integer $driver_id
 * @property integer $truck_id
 * @property string $trailerNumber
 * @property integer $pickFrom_id
 * @property string $PF_timeIn
 * @property string $PF_timeOut
 * @property string $PF_pickDate
 * @property integer $destination_id
 * @property string $D_timeIn
 * @property string $D_timeOut
 * @property string $D_dropDate
 * @property number $rate
 * @property number $miles
 * @property boolean $paid
 * @property string $notes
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
        'shipper_id',
        'driver_id',
        'truck_id',
        'carrier_id',
        'pickFrom_id',
        'PF_timeIn',
        'PF_timeOut',
        'PF_pickDate',
        'destination_id',
        'D_timeIn',
        'D_timeOut',
        'D_dropDate',
        'rate',
        'miles',
        'paid',
        'notes',
        'rateConfirmation',
        'buildOfLoading',
        'invoice',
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
        'shipper_id' => 'integer',
        'driver_id' => 'integer',
        'truck_id' => 'integer',
        'carrier_id' => 'string',
        'pickFrom_id' => 'integer',
        'PF_timeIn' => 'string',
        'PF_timeOut' => 'string',
        'PF_pickDate' => 'date',
        'destination_id' => 'integer',
        'D_timeIn' => 'string',
        'D_timeOut' => 'string',
        'D_dropDate' => 'date',
        'rate' => 'float',
        'miles' => 'float',
        'paid' => 'boolean',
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
        'loadNumber' => 'required|string|max:55',
        'shipper_id' => 'nullable',
        'driver_id' => 'nullable',
        'truck_id' => 'nullable',
        'carrier_id' => 'nullable|string|max:55',
        'pickFrom_id' => 'nullable',
        'PF_timeIn' => 'nullable|string|max:255',
        'PF_timeOut' => 'nullable|string|max:255',
        'PF_pickDate' => 'nullable',
        'destination_id' => 'nullable',
        'D_timeIn' => 'nullable|string|max:255',
        'D_timeOut' => 'nullable|string|max:255',
        'D_dropDate' => 'nullable',
        'rate' => 'required|numeric',
        'miles' => 'required|numeric',
        'paid' => 'required|boolean',
        'notes' => 'nullable|string',
        'user_created' => 'nullable',
        'user_modified' => 'nullable',
        'created_at' => 'nullable',
        'updated_at' => 'nullable',
        'rateConfirmation' => 'nullable',
        'buildOfLoading' => 'nullable',
        'invoice' => 'nullable',
    ];


    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     **/
    public function destination()
    {
        return $this->belongsTo(\App\Models\Destination::class, 'destination_id');
    }

    public function carrier()
    {
        return $this->belongsTo(\App\Models\Carriers::class, 'carrier_id');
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

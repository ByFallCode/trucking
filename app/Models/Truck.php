<?php

namespace App\Models;

use Eloquent as Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Auth;

/**
 * Class Truck
 * @package App\Models
 * @version January 25, 2022, 10:12 pm UTC
 *
 * @property \Illuminate\Database\Eloquent\Collection $drivers
 * @property \Illuminate\Database\Eloquent\Collection $loads
 * @property string $truckNumber
 * @property string $truckName
 * @property string $vinNumber
 * @property string $licensePlate
 * @property number $miles
 * @property integer $user_created
 * @property integer $user_modified
 */
class Truck extends Model
{
    use SoftDeletes;

    use HasFactory;

    public $table = 'trucks';

    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';


    protected $dates = ['deleted_at'];



    public $fillable = [
        'truckNumber',
        'truckName',
        'vinNumber',
        'licensePlate',
        'miles',
        'registration',
        'insurance',
        'IFTA',
        'UCR',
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
        'truckNumber' => 'string',
        'truckName' => 'string',
        'vinNumber' => 'string',
        'licensePlate' => 'string',
        'miles' => 'float',
        'user_created' => 'integer',
        'user_modified' => 'integer'
    ];

    /**
     * Validation rules
     *
     * @var array
     */
    public static $rules = [
        'truckNumber' => 'required|string|max:55',
        'truckName' => 'required|string|max:55',
        'vinNumber' => 'nullable|string|max:55',
        'licensePlate' => 'nullable|string|max:55',
        'miles' => 'required|numeric',
        'user_created' => 'nullable',
        'user_modified' => 'nullable',
        'created_at' => 'nullable',
        'updated_at' => 'nullable',
        'deleted_at' => 'nullable'
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     **/
    public function drivers()
    {
        return $this->hasMany(\App\Models\Driver::class, 'truck_id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     **/
    public function loads()
    {
        return $this->hasMany(\App\Models\Load::class, 'truck_id');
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

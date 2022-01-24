<?php

namespace App\Models;

use Eloquent as Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Auth;

/**
 * Class Driver
 * @package App\Models
 * @version January 21, 2022, 10:29 pm UTC
 *
 * @property \Illuminate\Database\Eloquent\Collection $loads
 * @property \Illuminate\Database\Eloquent\Collection $penalities
 * @property string $firstName
 * @property string $lastName
 * @property string $telephone
 * @property string $email
 * @property string $mark
 * @property string $truckNumber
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
        'mark',
        'truckNumber',
        'fuelCard',
        'notes',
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
        'mark' => 'string',
        'truckNumber' => 'string',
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
        'mark' => 'required|string|max:55',
        'truckNumber' => 'required|string|max:55',
        'fuelCard' => 'required|string|max:55',
        'notes' => 'required|string',
        'user_created' => 'nullable',
        'user_modified' => 'nullable',
        'created_at' => 'nullable',
        'updated_at' => 'nullable',
        'deleted_at' => 'nullable'
    ];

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

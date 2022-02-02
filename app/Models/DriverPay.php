<?php

namespace App\Models;

use Eloquent as Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Auth;

/**
 * Class DriverPay
 * @package App\Models
 * @version January 29, 2022, 10:26 pm UTC
 *
 * @property \App\Models\Load $load
 * @property integer $load_id
 * @property string $paymentMethod
 * @property integer $amount
 * @property integer $trailerPay
 * @property integer $fuel
 * @property integer $advance
 * @property integer $user_created
 * @property integer $user_modified
 */
class DriverPay extends Model
{
    use SoftDeletes;

    use HasFactory;

    public $table = 'driver_pays';

    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';


    protected $dates = ['deleted_at'];



    public $fillable = [
        'load_id',
        'paymentMethod',
        'amount',
        'trailerPay',
        'fuel',
        'advance',
        'insurance',
        'detention',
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
        'load_id' => 'integer',
        'paymentMethod' => 'string',
        'amount' => 'integer',
        'trailerPay' => 'integer',
        'fuel' => 'integer',
        'advance' => 'integer',
        'insurance' => 'integer',
        'detention' => 'integer',
        'user_created' => 'integer',
        'user_modified' => 'integer'
    ];

    /**
     * Validation rules
     *
     * @var array
     */
    public static $rules = [
        'load_id' => 'nullable',
        'paymentMethod' => 'required|string',
        'amount' => 'required',
        'trailerPay' => 'nullable|integer',
        'fuel' => 'nullable|integer',
        'advance' => 'nullable|integer',
        'insurance' => 'nullable|integer',
        'detention' => 'nullable|integer',
        'notes' => 'nullable',
        'user_created' => 'nullable',
        'user_modified' => 'nullable',
        'created_at' => 'nullable',
        'updated_at' => 'nullable',
        'deleted_at' => 'nullable'
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     **/
    public function loadModel()
    {
        return $this->belongsTo(\App\Models\Load::class, 'load_id');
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

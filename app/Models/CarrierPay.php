<?php

namespace App\Models;

use Eloquent as Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Auth;

/**
 * Class CarrierPay
 * @package App\Models
 * @version January 31, 2022, 8:21 pm UTC
 *
 * @property \App\Models\Carrier $carrier
 * @property integer $carrier_id
 * @property string $paymentType
 * @property integer $amount
 * @property integer $user_created
 * @property integer $user_modified
 */
class CarrierPay extends Model
{
    use SoftDeletes;

    use HasFactory;

    public $table = 'carrier_pays';

    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';


    protected $dates = ['deleted_at'];



    public $fillable = [
        'carrier_id',
        'paymentType',
        'amount',
        'balancePay',
        'insurance',
        'repair',
        'fuel',
        'parts',
        'labor',
        'lumper',
        'truckPayment',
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
        'carrier_id' => 'integer',
        'paymentType' => 'string',
        'amount' => 'integer',
        'balancePay' => 'string',
        'user_created' => 'integer',
        'user_modified' => 'integer'
    ];

    /**
     * Validation rules
     *
     * @var array
     */
    public static $rules = [
        'carrier_id' => 'required|integer',
        'paymentType' => 'required|string',
        'amount' => 'required',
        'balancePay' => 'required',
        'insurance' => 'nullable',
        'repair' => 'nullable',
        'fuel' => 'nullable',
        'parts' => 'nullable',
        'labor' => 'nullable',
        'lumper' => 'nullable',
        'truckPayment' => 'nullable',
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
    public function carrier()
    {
        return $this->belongsTo(\App\Models\Carriers::class, 'carrier_id');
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

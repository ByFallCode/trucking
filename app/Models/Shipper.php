<?php

namespace App\Models;

use Eloquent as Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Auth;

/**
 * Class Shipper
 * @package App\Models
 * @version January 21, 2022, 10:16 pm UTC
 *
 * @property \Illuminate\Database\Eloquent\Collection $loads
 * @property string $customerName
 * @property string $adresse
 * @property string $city
 * @property string $zip
 * @property string $state
 * @property string $country
 * @property string $telephone
 * @property string $email
 * @property string $mc
 * @property string $notes
 * @property integer $user_created
 * @property integer $user_modified
 */
class Shipper extends Model
{
    use SoftDeletes;

    use HasFactory;

    public $table = 'shippers';

    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';


    protected $dates = ['deleted_at'];



    public $fillable = [
        'customerName',
        'adresse',
        'city',
        'zip',
        'state',
        'country',
        'telephone',
        'email',
        'mc',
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
        'customerName' => 'string',
        'adresse' => 'string',
        'city' => 'string',
        'zip' => 'string',
        'state' => 'string',
        'country' => 'string',
        'telephone' => 'string',
        'email' => 'string',
        'mc' => 'string',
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
        'customerName' => 'required|string|max:55',
        'adresse' => 'required|string|max:55',
        'city' => 'required|string|max:55',
        'zip' => 'required|string|max:55',
        'state' => 'required|string|max:55',
        'country' => 'required|string|max:55',
        'telephone' => 'required|string|max:55',
        'email' => 'required|string|max:55',
        'mc' => 'required|string|max:55',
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
        return $this->hasMany(\App\Models\Load::class, 'shipper_id');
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

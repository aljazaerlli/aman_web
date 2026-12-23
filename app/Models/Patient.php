<?php

namespace App\Models;

use Attribute;
use App\Models\Payment;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Auth\Authenticatable as AuthenticatableTrait;

class Patient extends Model implements Authenticatable
{
    use HasFactory, AuthenticatableTrait;
    protected $fillable = [
        'name',
        'email',
        'password', 'role','google_id',
    ];
    protected $casts = [
        'email_verified_at' => 'datetime',
        'email' =>'encrypted',
        'name' =>'encrypted',
    ];

    public function bookings()
{
    return $this->hasMany(Booking::class);
}
public static function clientID()
    {
        return env('ZOOM_CLIENT_ID');
    }

    public static function clientSecret()
    {
        return env('ZOOM_CLIENT_SECRET');
    }

    public static function accountID()
    {
        return env('ZOOM_ACCOUNT_ID');
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
 
   }


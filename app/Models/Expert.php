<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Contracts\Auth\Authenticatable;
use Laravel\Cashier\Billable;
use Illuminate\Auth\Authenticatable as AuthenticatableTrait;

class Expert extends Model implements Authenticatable
{
    use HasFactory, AuthenticatableTrait , Billable;
    protected $table = 'experts';
    protected $fillable = [ 'id',
        'name', 'email', 'password', 'image', 'specialization', 'education','years_of_experience', 'rate', 'speaks', 'role',
    ];
    public function getSpecializationAttribute($value)
    {
        return explode(',', $value);
    }

    // Mutator for the 'specialization' attribute
    public function setSpecializationAttribute($value)
    {
        $this->attributes['specialization'] = implode(',', $value);
    }
    public function appointments()
    {
        return $this->hasMany(Appointment::class, 'expert_id', 'id');
    }

    public function isAdmin()
    {
        return false; // Experts are not admins in this example
    }

    public function isExpert()
    {
        return true; // Experts are considered experts in this example
    }
}

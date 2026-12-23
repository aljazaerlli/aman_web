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
        'name', 'email', 'password', 'image', 'specialization', 'education','years_of_experience', 'rate', 'speaks', 'about_me', 'role',
    ];
    // Split into a clean list: trims spaces and strips stray quotes/brackets
    // (e.g. '"trauma", "family"' or '["anxiety","depression"]').
    public function getSpecializationAttribute($value)
    {
        $items = array_map(fn ($s) => trim($s, " \t\n\r\"'[]"), explode(',', (string) $value));
        return array_values(array_filter($items, fn ($s) => $s !== ''));
    }

    // Mutator for the 'specialization' attribute
    public function setSpecializationAttribute($value)
    {
        if (!is_array($value)) {
            $value = explode(',', (string) $value);
        }
        $items = array_map(fn ($s) => trim($s, " \t\n\r\"'[]"), $value);
        $this->attributes['specialization'] = implode(', ', array_filter($items, fn ($s) => $s !== ''));
    }

    // Fall back to a default avatar when the stored photo file is missing.
    public function getImageAttribute($value)
    {
        return ($value && file_exists(public_path($value))) ? $value : 'template/img/user.jpg';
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

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Auth\Authenticatable as AuthenticatableTrait;

class Admin extends Model implements Authenticatable
{
    use HasFactory, AuthenticatableTrait;
    protected $table = 'admins';
    protected $fillable = ['name', 'email', 'password', 'role'];

    public function isAdmin()
    {
        return true; // Experts are not admins in this example
    }

    public function isExpert()
    {
        return false; // Experts are considered experts in this example
    }
}




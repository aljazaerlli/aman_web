<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use App\Interfaces\UserInterface;

class Admin extends Authenticatable implements UserInterface
{
    use HasFactory;

    protected $fillable = [
        'name', 'email', 'password', 'role'
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    // UserInterface implementation
    public function getEmail(): string
    {
        return $this->email;
    }

    public function getRole(): string
    {
        return $this->role;
    }

    public function getName(): string
    {
        return $this->name;
    }

    // Add the missing method
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    // You might also want these for consistency
    public function isExpert(): bool
    {
        return $this->role === 'expert';
    }

    public function isPatient(): bool
    {
        return $this->role === 'patient';
    }
}
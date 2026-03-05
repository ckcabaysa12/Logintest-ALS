<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens; // <--- 1. ADD THIS IMPORT

class User extends Authenticatable
{
    use HasApiTokens, Notifiable; // <--- 2. ADD HasApiTokens HERE

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    
}
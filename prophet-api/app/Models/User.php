<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens; 
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Authenticatable
{
    use HasApiTokens, Notifiable, HasFactory; 

  protected $fillable = [
    'username',
    'full_name',
    'name',
    'email',
    'phone_number',
    'home_address',
    'password',
];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function teams()
    {
return $this->belongsToMany(User::class, 'team_user', 'team_id', 'user_id');    }
}
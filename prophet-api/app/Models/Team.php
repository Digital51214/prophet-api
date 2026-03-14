<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Team extends Model
{
    use HasFactory;

    protected $fillable = [
    'team_name',
    'team_code',
    'owner_id',
    'business_address',
    'employee_count',
    'plan_type',
    'billing_amount'
];

    public function users()
    {
return $this->belongsToMany(Team::class, 'team_user', 'team_id', 'user_id');    }

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }
}
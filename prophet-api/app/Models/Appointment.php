<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
 protected $fillable = [
    'user_id',
    'client_name',
    'appointment_time',
    'appointment_date',
    'phone_number',
    'location',
    'status'
];
}

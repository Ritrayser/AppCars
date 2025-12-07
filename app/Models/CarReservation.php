<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CarReservation extends Model
{
    protected $fillable = [
        'car_id', 
        'user_id', 
        'start_time', 
        'end_time'
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
    ];

    public function car()
    {
        return $this->belongsTo(Car::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

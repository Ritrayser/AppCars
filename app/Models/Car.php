<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Car extends Model
{
     protected $fillable = [
        'name',
        'car_model_id', 
    ];

    public function carModel()
    {
        return $this->belongsTo(CarModel::class);
    }

    public function reservations()
    {
        return $this->hasMany(CarReservation::class);
    }
}

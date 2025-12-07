<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ComfortCategory extends Model
{
    protected $fillable = [
        'name'
    ];

    public function positions()
    {
        return $this->belongsToMany(Position::class, 'position_categories');
    }

    public function models()
    {
        return $this->hasMany(CarModel::class);
    }
}

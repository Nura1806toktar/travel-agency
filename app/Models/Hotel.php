<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hotel extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'city_id',
        'stars',
        'price_per_night',
        'image'
    ];

    public function city()
    {
        return $this->belongsTo(City::class);
    }
}

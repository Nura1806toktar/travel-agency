<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tour extends Model
{
    use HasFactory;

    protected $fillable = [
        'country_id',
        'city_id',
        'hotel_id',
        'name',
        'duration',
        'price',
        'start_date',
        'end_date'
    ];

    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    public function city()
    {
        return $this->belongsTo(City::class);
    }

    public function hotel()
    {
        return $this->belongsTo(Hotel::class);
    }

    public function contracts()
    {
        return $this->hasMany(Contract::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contract extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id',
        'employee_id',
        'tour_id',
        'total_amount',
        'contract_date'
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function tour()
    {
        return $this->belongsTo(Tour::class);
    }

    public function services()
    {
        return $this->hasMany(ContractService::class);
    }
}

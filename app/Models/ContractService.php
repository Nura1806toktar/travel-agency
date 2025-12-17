<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContractService extends Model
{
    use HasFactory;

    protected $fillable = [
        'contract_id',
        'service_name',
        'amount'
    ];

    public function contract()
    {
        return $this->belongsTo(Contract::class);
    }
}

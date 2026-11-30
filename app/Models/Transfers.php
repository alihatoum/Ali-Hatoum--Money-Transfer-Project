<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Beneficiary;

class Transfers extends Model
{
    protected $table = 'transfers';

    protected $fillable = [
        'sender_id',
        'beneficiary_id',
        'agent_id',
        'amount',
        'from_currency',
        'to_currency',
        'converted_amount',
        'fee',
        'total_amount',
        'transfer_speed',
        'status',
        'tracking_code',
    ];

    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function beneficiary()
    {
        return $this->belongsTo(Beneficiary::class, 'beneficiary_id');
    }

    public function agent()
    {
        return $this->belongsTo(User::class, 'agent_id');
    }
}

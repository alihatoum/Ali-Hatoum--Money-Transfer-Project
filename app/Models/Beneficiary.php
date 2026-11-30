<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Beneficiary extends Model
{
    protected $fillable = [
        'user_id',
        'full_name',
        'country',
        'payout_method',
        'bank_account',
        'mobile_wallet_number'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}


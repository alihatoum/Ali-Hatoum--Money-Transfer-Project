<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Commission;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'agent_id',
        'amount',
        'type',
        'status', // pending, ready_for_payout, completed, cancelled, pending_agent_action
        'reference_code',
        'otp_code',
        'description',
    ];

    protected $casts = [
        'amount' => 'decimal:4',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function agent()
    {
        return $this->belongsTo(User::class, 'agent_id');
    }

    public function commission()
    {
        return $this->hasOne(Commission::class);
    }
}

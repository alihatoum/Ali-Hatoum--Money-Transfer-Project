<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Transfers;      // your Transfers model
use App\Models\Beneficiary;
use App\Models\Promotion;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // ===== USER STATS (BASED ON sender_id) =====
        $totalSent = Transfers::where('sender_id', $user->id)->sum('amount');

        $pendingTransfers = Transfers::where('sender_id', $user->id)
            ->where('status', 'pending')
            ->count();

        $completedTransfers = Transfers::where('sender_id', $user->id)
            ->where('status', 'completed')
            ->count();

        // beneficiaries table really has user_id (I checked your migration)
        $beneficiariesCount = Beneficiary::where('user_id', $user->id)->count();

        // promotions are global, not per user
        $activePromotions = Promotion::whereDate('start_date', '<=', now())
            ->whereDate('end_date', '>=', now())
            ->count();

        // ===== RECENT TRANSFERS FOR THIS USER =====
        $recentTransfers = Transfers::where('sender_id', $user->id)
            ->latest()
            ->take(10)
            ->get();

        return view('dashboards.user', compact(
            'totalSent',
            'pendingTransfers',
            'completedTransfers',
            'beneficiariesCount',
            'activePromotions',
            'recentTransfers'
        ));
    }
}

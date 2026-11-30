<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Transaction; // Added this use statement

class DashboardController extends Controller
{
    public function index()
    {
        $agent = Auth::user();
        
        // Stats
        $totalCommission = $agent->commissions()->sum('amount');
        $walletBalance = $agent->wallet_balance;
        
        $dailyCommission = $agent->commissions()
            ->whereDate('created_at', now()->today())
            ->sum('amount');
            
        $monthlyCommission = $agent->commissions()
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('amount');

        // Transactions
        $recentTransactions = $agent->agentTransactions()->latest()->take(5)->get();
        
        // Incoming Requests (Pending Agent Action)
        $incomingRequests = Transaction::where('status', 'pending_agent_action')
            // Ideally filtered by location or other logic if open to all agents, 
            // or specific agent if assigned. For now, let's assume open pool or assigned.
            // Requirement says "Queue of tasks for the agent". 
            // Let's assume assigned to this agent OR null agent_id (open pool).
            ->where(function($q) use ($agent) {
                $q->where('agent_id', $agent->id)
                  ->orWhereNull('agent_id');
            })
            ->latest()
            ->get();

        return view('agent.dashboard', compact(
            'totalCommission', 
            'dailyCommission', 
            'monthlyCommission', 
            'walletBalance', 
            'recentTransactions',
            'incomingRequests'
        ));
    }
}

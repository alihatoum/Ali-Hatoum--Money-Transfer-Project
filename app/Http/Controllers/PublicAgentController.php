<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class PublicAgentController extends Controller
{
    public function index()
    {
        $agents = User::where('role', 'agent')->with('agentProfile')->get();
        return view('agents.index', compact('agents'));
    }

    public function show($id)
    {
        $agent = User::where('role', 'agent')->where('id', $id)->with(['agentProfile', 'reviewsReceived.user'])->firstOrFail();
        return view('agents.show', compact('agent'));
    }
}

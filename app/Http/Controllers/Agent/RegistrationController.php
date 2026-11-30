<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Models\AgentProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RegistrationController extends Controller
{
    public function create()
    {
        return view('agent.registration.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'business_name' => 'required|string|max:255',
            'license_number' => 'required|string|max:255',
            'document' => 'required|file|mimes:pdf,jpg,png|max:2048',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'working_hours' => 'nullable|json',
        ]);

        DB::transaction(function () use ($request) {
            $user = Auth::user();
            $path = $request->file('document')->store('agent_documents');

            AgentProfile::create([
                'user_id' => $user->id,
                'business_name' => $request->business_name,
                'license_number' => $request->license_number,
                'document_path' => $path,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
                'working_hours' => json_decode($request->working_hours, true),
            ]);

            $user->update(['role' => 'agent']);
        });

        return redirect()->route('agent.dashboard')->with('success', 'Agent registration successful!');
    }
}

<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function update(Request $request)
    {
        $request->validate([
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'working_hours' => 'required|json',
            'opening_time' => 'nullable|date_format:H:i',
            'closing_time' => 'nullable|date_format:H:i',
        ]);

        $user = Auth::user();
        $user->agentProfile()->update([
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'working_hours' => json_decode($request->working_hours, true),
            'opening_time' => $request->opening_time,
            'closing_time' => $request->closing_time,
        ]);

        return back()->with('success', 'Profile updated successfully!');
    }
}

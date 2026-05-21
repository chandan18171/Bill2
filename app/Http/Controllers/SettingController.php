<?php

namespace App\Http\Controllers; // Define the namespace for the controller

use App\Models\Setting; // Import the Setting model
use Illuminate\Http\Request; // Import Request for input handling
use Illuminate\Support\Facades\Auth; // Import Auth facade for current user

class SettingController extends Controller // Define our SettingController class
{
    /**
     * Display the settings page.
     */
    public function index() // Index method
    {
        // Get the global settings for the entire application
        $settings = Setting::first(); 
        
        // If no settings exist yet, create a temporary empty one for the view
        if (!$settings) {
            $settings = new Setting();
            $settings->price_water = 0; // Default price
            $settings->price_electricity = 0; // Default price
            $settings->limit_water = 0; // Default limit
            $settings->limit_electricity = 0; // Default limit
        }

        // Return view with setting data (user can only view these now)
        return view('settings', compact('settings'));
    }
    /**
     * Update the user's profile settings.
     */
    public function updateProfile(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255', 'regex:/^[a-zA-Z\s]+$/'],
            'dob' => 'nullable|date',
            'phone' => ['nullable', 'string', 'max:15', 'regex:/^\+91[0-9]{10}$/'],
        ], [
            'name.regex' => 'The name may only contain alphabets and spaces.',
            'phone.regex' => 'The contact number must start with +91 followed by 10 digits.',
        ]);

        $user = Auth::user();
        $user->update([
            'name' => $request->name,
            'dob' => $request->dob,
            'phone' => $request->phone,
        ]);

        return redirect()->back()->with('success', 'Profile updated successfully!');
    }
}

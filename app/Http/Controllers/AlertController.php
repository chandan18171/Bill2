<?php

namespace App\Http\Controllers; // Define namespace

use App\Models\Alert; // Import Alert model
use Illuminate\Http\Request; // Import Request
use Illuminate\Support\Facades\Auth; // Import Auth facade

class AlertController extends Controller // Define AlertController class
{
    /**
     * List all alerts for the user.
     */
    public function index() // Index method
    {
        // Get all alerts for the user, starting with the newest
        $alerts = Alert::where('user_id', Auth::id())->latest()->get();
        
        return view('alerts.index', compact('alerts')); // Return alerts view
    }

    /**
     * Mark a specific alert as read.
     */
    public function markRead($id) // Mark read method
    {
        // Find alert owned by user or fail
        $alert = Alert::where('user_id', Auth::id())->findOrFail($id);
        
        // Update is_read column to true
        $alert->update(['is_read' => true]);
        
        return redirect()->back()->with('success', 'Alert marked as read.'); // Redirect back
    }
}

<?php

namespace App\Http\Controllers; // Define the namespace for the controller

use App\Models\Reading; // Import the Reading model
use App\Models\Alert; // Import the Alert model
use Illuminate\Http\Request; // Import the Request class
use Illuminate\Support\Facades\Auth; // Import the Auth facade for logged-in user
use Carbon\Carbon; // Import Carbon for date handling

class DashboardController extends Controller // Define our DashboardController class
{
    /**
     * Display the application dashboard.
     */
    public function index() // Main method for the dashboard
    {
        $userId = Auth::id(); // Get the ID of the currently logged-in user
        
        // 1. Get this month's total water consumption
        $waterMonthly = Reading::where('user_id', $userId) // Filter by user
            ->where('type', 'water') // Filter by water type
            ->whereMonth('date', Carbon::now()->month) // Filter by current month
            ->whereYear('date', Carbon::now()->year) // Filter by current year
            ->sum('consumption'); // Sum the consumption values
            
        // 2. Get this month's total electricity consumption
        $electricityMonthly = Reading::where('user_id', $userId) // Filter by user
            ->where('type', 'electricity') // Filter by electricity type
            ->whereMonth('date', Carbon::now()->month) // Filter by current month
            ->whereYear('date', Carbon::now()->year) // Filter by current year
            ->sum('consumption'); // Sum the consumption values

        // 3. Prepare Chart Data (Last 6 Months)
        $waterData = []; // Array to hold water chart values
        $electricityData = []; // Array to hold electricity chart values
        $months = []; // Array to hold month name labels
        
        for ($i = 5; $i >= 0; $i--) { // Loop back for the last 6 months
            $date = Carbon::now()->subMonths($i); // Calculate the specific month
            $months[] = $date->format('M'); // Store month name (e.g., Jan, Feb)
            
            // Sum water consumption for this specific month
            $waterData[] = Reading::where('user_id', $userId) // Filter by user
                ->where('type', 'water') // Filter by water
                ->whereMonth('date', $date->month) // Filter by specific month in loop
                ->whereYear('date', $date->year) // Filter by specific year in loop
                ->sum('consumption'); // Sum it
                
            // Sum electricity consumption for this specific month
            $electricityData[] = Reading::where('user_id', $userId) // Filter by user
                ->where('type', 'electricity') // Filter by electricity
                ->whereMonth('date', $date->month) // Filter by specific month
                ->whereYear('date', $date->year) // Filter by specific year
                ->sum('consumption'); // Sum it
        }

        // 4. Get unread alerts
        $unreadAlerts = Alert::where('user_id', $userId) // Filter by user
            ->where('is_read', false) // Only get unread ones
            ->latest() // Newest first
            ->get(); // Fetch the collection

        // 5. Get current settings for threshold data
        $settings = \App\Models\Setting::first();

        // Return the dashboard view with all data passed to it
        return view('dashboard', compact(
            'waterMonthly', 
            'electricityMonthly', 
            'waterData', 
            'electricityData', 
            'months', 
            'unreadAlerts',
            'settings'
        ));

    }
}

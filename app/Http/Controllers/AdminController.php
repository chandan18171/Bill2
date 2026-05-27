<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\User; // Import the User model
use App\Models\Reading; // Import the Reading model
use App\Models\Alert; // Import the Alert model
use App\Models\Setting; // Import the Setting model
use Illuminate\Support\Facades\DB; // Import DB for complex queries
use Carbon\Carbon; // Import Carbon for date and time calculations

class AdminController extends Controller
{
    /**
     * Show the admin dashboard with statistics.
     */
    public function dashboard()
    {
        // Initialize an array to hold the month labels (like 'Dec 2025')
        $months = [];
        // Initialize an array to hold total water consumption per month
        $waterData = [];
        // Initialize an array to hold total electricity consumption per month
        $electricityData = [];

        // Loop from 5 down to 0 to dynamically build data for the last 6 months
        for ($i = 5; $i >= 0; $i--) {
            // Get a Carbon instance representing the date shifted back by $i months
            $month = Carbon::now()->subMonths($i);
            
            // Add formatted month and year label to the months array
            $months[] = $month->format('M Y');
            
            // Query total water consumption for this specific month from database
            $waterData[] = Reading::where('type', 'water')
                // Filter the query to only match the calculated year
                ->whereYear('date', $month->year)
                // Filter the query to only match the calculated month
                ->whereMonth('date', $month->month)
                // Calculate the sum of the consumption column for these readings
                ->sum('consumption');
            
            // Query total electricity consumption for this specific month from database
            $electricityData[] = Reading::where('type', 'electricity')
                // Filter the query to only match the calculated year
                ->whereYear('date', $month->year)
                // Filter the query to only match the calculated month
                ->whereMonth('date', $month->month)
                // Calculate the sum of the consumption column for these readings
                ->sum('consumption');
        }

        // Count all registered users whose role equals 'user'
        $totalUsers = User::where('role', 'user')->count();
        // Count the total number of utility readings recorded in the database
        $totalReadings = Reading::count();
        // Count the total number of alerts where is_read status is false
        $unreadAlerts = Alert::where('is_read', false)->count();

        // Return the admin dashboard blade view with the fetched statistics
        return view('admin.dashboard', compact(
            // Pass the count of users to the blade template
            'totalUsers',
            // Pass the count of readings to the blade template
            'totalReadings', 
            // Pass the count of unread alerts to the blade template
            'unreadAlerts',
            // Pass the month labels array to the blade template
            'months',
            // Pass the water consumption array to the blade template
            'waterData',
            // Pass the electricity consumption array to the blade template
            'electricityData'
        ));
    }

    /**
     * Show the list of all users.
     */
    public function users()
    {
        // Fetch all users who are not admins
        $users = User::where('role', 'user')->get();
        // Return view with users data
        return view('admin.users', compact('users'));
    }

    /**
     * Deactivate a user account.
     */
    public function deactivate($id)
    {
        // Find the user by their ID
        $user = User::findOrFail($id);

        // Prevent deactivating an administrator
        if ($user->role == 'admin') {
            return redirect()->back()->with('error', 'Cannot deactivate admin');
        }

        // Set status to inactive and save
        $user->is_active = false;
        $user->save();

        // Redirect back with success message
        return redirect('/admin/users')->with('success', 'User deactivated successfully');
    }

    /**
     * Activate a user account.
     */
    public function activate($id)
    {
        // Find the user by their ID
        $user = User::findOrFail($id);

        // Set status to active and save
        $user->is_active = true;
        $user->save();

        // Redirect back with success message
        return redirect('/admin/users')->with('success', 'User activated successfully');
    }

    /**
     * List all readings from all users.
     */
    public function readings()
    {
        // Get all readings with user info, ordered by newest first
        $readings = Reading::with('user')->orderBy('created_at', 'DESC')->get();
        // Return view with readings data
        return view('admin.readings', compact('readings'));
    }

    /**
     * List all alerts generated for all users.
     */
    public function alerts()
    {
        // Get all alerts with user info, ordered by newest first
        $alerts = Alert::with('user')->orderBy('created_at', 'DESC')->get();
        // Return view with alerts data
        return view('admin.alerts', compact('alerts'));
    }

    /**
     * Show global settings.
     */
    public function settings()
    {
        // Get the first settings row
        $settings = Setting::first();

        // If no settings exist yet, create a temporary empty one for the view
        if (!$settings) {
            $settings = new Setting();
        }

        // Return view with settings data
        return view('admin.settings', compact('settings'));
    }

    /**
     * Update global settings.
     */
    public function updateSettings(Request $request)
    {
        // Validate that all fields are numeric and positive
        $request->validate([
            'price_water' => 'required|numeric|min:0',
            'price_electricity' => 'required|numeric|min:0',
            'limit_water' => 'required|numeric|min:0',
            'limit_electricity' => 'required|numeric|min:0',
        ]);

        // Update the existing settings or create a new one if it doesn't exist
        Setting::updateOrCreate(
            [], // No specific search criteria (only one row exists)
            [
                'price_water' => $request->price_water,
                'price_electricity' => $request->price_electricity,
                'limit_water' => $request->limit_water,
                'limit_electricity' => $request->limit_electricity,
            ]
        );

        // Redirect back with success message
        return redirect()->back()->with('success', 'Settings updated successfully');
    }
}

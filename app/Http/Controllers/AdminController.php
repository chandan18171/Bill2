<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\User; // Import the User model
use App\Models\Reading; // Import the Reading model
use App\Models\Alert; // Import the Alert model
use App\Models\Setting; // Import the Setting model
use Illuminate\Support\Facades\DB; // Import DB for complex queries

class AdminController extends Controller
{
    /**
     * Show the admin dashboard with statistics.
     */
    public function dashboard()
    {
        // Count total registered users with role 'user'
        $totalUsers = User::where('role', 'user')->count();

        // Count all readings entered in the system
        $totalReadings = Reading::count();

        // Count all alerts that have not been read yet
        $unreadAlerts = Alert::where('is_read', false)->count();

        // Get total water consumption for the last 6 months
        $waterData = Reading::where('type', 'water')
            ->select(DB::raw('SUM(consumption) as total'), DB::raw("DATE_FORMAT(date, '%M') as month"))
            ->groupBy('month')
            ->orderBy('date', 'desc')
            ->limit(6)
            ->get();

        // Get total electricity consumption for the last 6 months
        $electricityData = Reading::where('type', 'electricity')
            ->select(DB::raw('SUM(consumption) as total'), DB::raw("DATE_FORMAT(date, '%M') as month"))
            ->groupBy('month')
            ->orderBy('date', 'desc')
            ->limit(6)
            ->get();

        // Get current settings for threshold data
        $settings = Setting::first();

        // Return the dashboard view with all gathered data
        return view('admin.dashboard', compact('totalUsers', 'totalReadings', 'unreadAlerts', 'waterData', 'electricityData', 'settings'));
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

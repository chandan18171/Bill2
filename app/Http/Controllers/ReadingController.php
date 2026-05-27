<?php

namespace App\Http\Controllers; // Define the namespace for the controller

use App\Models\Reading; // Import the Reading model
use App\Models\Setting; // Import the Setting model
use App\Models\Alert; // Import the Alert model
use App\Mail\ThresholdAlert; // Import the Mailable class
use Illuminate\Http\Request; // Import Request for user input
use Illuminate\Support\Facades\Auth; // Import Auth for current user
use Illuminate\Support\Facades\Mail; // Import Mail for threshold alerts
use Carbon\Carbon; // Import Carbon for date handling

class ReadingController extends Controller // Define the ReadingController class
{
    /**
     * Show all readings for the logged-in user.
     */
    public function index() // Index method
    {
        $readings = Reading::where('user_id', Auth::id()) // Only get readings of current user
            ->latest() // Newest first
            ->get(); // Fetch all
            
        return view('readings.index', compact('readings')); // Return view with readings data
    }

    /**
     * Show the form to create a new reading.
     */
    public function create() // Create form method
    {
        return view('readings.create'); // Return the create blade view
    }

    /**
     * Store a newly created reading — with proper validation and consumption calculation.
     */
    public function store(Request $request) // Store method
    {
        // 1. Validate the incoming form data with strict rules
        $request->validate([
            'type'          => 'required|in:water,electricity',          // Must be exactly water or electricity
            'reading_value' => 'required|numeric|min:0',                 // Must be a non-negative number
            'date'          => 'required|date|before_or_equal:today',    // Cannot enter a future date
        ]);

        $userId = Auth::id(); // Get the current logged-in user's ID

        // 2. Find the last reading for this user AND same type, ordered by date (newest first)
        $lastReading = Reading::where('user_id', $userId) // Only this user's data
            ->where('type', $request->type)               // Same type (water or electricity)
            ->orderBy('date', 'desc')                     // Get the most recent one
            ->first();                                    // Fetch only that one

        // 3. If a previous reading exists, validate that the new value is greater
        if ($lastReading) {
            if ($request->reading_value <= $lastReading->reading_value) {
                // New value must be bigger than the last meter read — send back with error
                return back()
                    ->withInput() // Keep form data filled
                    ->withErrors(['reading_value' => 'Reading value must be greater than previous reading of ' . $lastReading->reading_value]);
            }

            // Calculate consumption = new value minus the previous meter reading
            $consumption = $request->reading_value - $lastReading->reading_value;
        } else {
            // This is the very first reading of this type — no consumption yet
            $consumption = 0;
        }

        // 4. Save the new reading record to the database
        Reading::create([
            'user_id'       => $userId,                  // Store owner
            'type'          => $request->type,            // Water or electricity
            'reading_value' => $request->reading_value,   // The new meter value
            'consumption'   => $consumption,              // Calculated difference
            'date'          => $request->date,            // Date of the reading
        ]);

        // 5. Check if monthly usage has exceeded the limit and send alert if needed
        $this->checkThreshold($userId, $request->type); // Call internal helper

        // 6. Redirect back with success message
        return redirect()->route('readings.index')->with('success', 'Reading added successfully!');
    }

    /**
     * Show the form for editing an existing reading.
     */
    public function edit($id) // Edit method receives the reading ID
    {
        // Find reading that belongs to the current user (security: user can't edit others' data)
        $reading = Reading::where('user_id', Auth::id()) // Must belong to current user
            ->where('id', $id)                           // Must match the given ID
            ->first();                                   // Get the record

        // If reading not found (wrong ID or belongs to another user), redirect with error
        if (!$reading) {
            return redirect()->route('readings.index')->with('error', 'Reading not found.');
        }

        return view('readings.edit', compact('reading')); // Pass reading to the edit view
    }

    /**
     * Update an existing reading.
     */
    public function update(Request $request, $id) // Update method
    {
        // 1. Validate the incoming form data
        $request->validate([
            'type'          => 'required|in:water,electricity',  // Must be water or electricity
            'reading_value' => 'required|numeric|min:0',          // Must be a non-negative number
            'date'          => 'required|date',                   // Must be a valid date
        ]);

        $userId = Auth::id(); // Get the current user's ID

        // 2. Find the reading that belongs to this user
        $reading = Reading::where('user_id', $userId) // Security: only own records
            ->where('id', $id)                        // Match the given ID
            ->first();                                // Fetch it

        // If not found, redirect with error
        if (!$reading) {
            return redirect()->route('readings.index')->with('error', 'Reading not found.');
        }

        // 3. Get the reading that came BEFORE this one (same user, same type, exclude current, most recent)
        $previousReading = Reading::where('user_id', $userId)   // Same user
            ->where('type', $request->type)                      // Same type
            ->where('id', '!=', $id)                             // Exclude the current record being edited
            ->orderBy('date', 'desc')                            // Most recent first
            ->first();                                           // Just the one

        // 4. If a previous reading exists, validate the new value is greater
        if ($previousReading) {
            if ($request->reading_value <= $previousReading->reading_value) {
                // New value must be larger than last read — return error
                return back()
                    ->withInput()
                    ->withErrors(['reading_value' => 'Reading value must be greater than previous reading of ' . $previousReading->reading_value]);
            }

            // Recalculate consumption
            $consumption = $request->reading_value - $previousReading->reading_value;
        } else {
            // No previous reading — this is effectively the first entry
            $consumption = 0;
        }

        // 5. Save the updated values to the database
        $reading->reading_value = $request->reading_value; // Update reading value
        $reading->date          = $request->date;          // Update date
        $reading->type          = $request->type;          // Update type
        $reading->consumption   = $consumption;            // Update recalculated consumption
        $reading->save();                                  // Persist to database

        // 6. Redirect to list with success message
        return redirect()->route('readings.index')->with('success', 'Reading updated successfully!');
    }

    /**
     * Delete a reading record.
     */
    public function delete($id) // Delete method
    {
        // Find the reading that belongs to the current user (security check)
        $reading = Reading::where('user_id', Auth::id()) // Must be the owner's record
            ->where('id', $id)                           // Must match the given ID
            ->first();                                   // Fetch it

        // If not found (wrong ID or someone else's record), redirect with error
        if (!$reading) {
            return redirect()->route('readings.index')->with('error', 'Reading not found.');
        }

        $reading->delete(); // Delete the found record

        // Redirect back to the list with a success confirmation
        return redirect()->route('readings.index')->with('success', 'Reading deleted successfully!');
    }


    /**
     * Helper: Check if monthly consumption exceeds user settings limit.
     */
    private function checkThreshold($userId, $type) // Threshold checker
    {
        // 1. Get current month total consumption for this type
        $currentMonthUsage = Reading::where('user_id', $userId) // Filter user
            ->where('type', $type) // Filter type
            ->whereMonth('date', Carbon::now()->month) // Filter month
            ->whereYear('date', Carbon::now()->year) // Filter year
            ->sum('consumption'); // Total sum

        // 2. Get the user settings to find the limit
        $settings = Setting::first(); // Get global setting record
        
        if (!$settings) return; // If no settings found, skip threshold check

        // 3. Determine which limit to check based on type
        $limit = ($type == 'water') ? $settings->limit_water : $settings->limit_electricity;

        // 4. If usage is greater than limit, create alert and send email
        // if ($currentMonthUsage > $limit) {
            
        //     // A. Save the alert in the database
        //     Alert::create([
        //         'user_id' => $userId,
        //         'type' => $type,
        //         'message' => "Warning: Your {$type} consumption ({$currentMonthUsage}) has exceeded your limit of {$limit}.",
        //         'is_read' => false,
        //     ]);

        //     // B. Send the email notification
        //     $user = Auth::user(); // Get user object
        //     Mail::to($user->email)->send(new ThresholdAlert($user, $type, $currentMonthUsage, $limit)); // Send mailable
        // }
        if ($currentMonthUsage > $limit) {

    // Check if alert already sent this month for same type
    $alreadyAlerted = Alert::where('user_id', $userId)
        ->where('type', $type)
        ->whereMonth('created_at', now()->month)
        ->whereYear('created_at', now()->year)
        ->exists();

    // Only create alert and send email if NOT already alerted this month
    if (!$alreadyAlerted) {

        // A. Save alert in database
        Alert::create([
            'user_id' => $userId,
            'type'    => $type,
            'message' => "Warning: Your {$type} consumption ({$currentMonthUsage}) has exceeded your limit of {$limit}.",
            'is_read' => false,
        ]);

        // B. Send email (wrapped in try/catch so fake emails don't crash app)
        try {
            $user = Auth::user();
            Mail::to($user->email)->send(new ThresholdAlert($user, $type, $currentMonthUsage, $limit));
        } catch (\Exception $e) {
            // Email failed silently — alert is already saved in DB
        }
    }
}
    }
}

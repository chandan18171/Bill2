<?php

namespace App\Http\Controllers; // Define the namespace for the controller

use App\Models\Reading; // Import the Reading model
use App\Models\Setting; // Import the Setting model
use Illuminate\Http\Request; // Import Request
use Illuminate\Support\Facades\Auth; // Import Auth for user ID
use Illuminate\Support\Facades\DB; // Import DB for grouping queries

class SummaryController extends Controller // Define the SummaryController class
{
    /**
     * Show monthly consumption summary and estimated bills.
     */
    public function index() // Index method
    {
        $userId = Auth::id(); // Get ID
        
        // 1. Get global settings for prices
        $settings = Setting::first();
        
        // 2. Group recordings by Month & Year, pivoting water and electricity into the same row
        $summary = Reading::where('user_id', $userId)
            ->select(
                DB::raw('MONTH(date) as month'),
                DB::raw('YEAR(date) as year'),
                DB::raw("SUM(CASE WHEN type = 'water' THEN consumption ELSE 0 END) as water_usage"), // Sum water
                DB::raw("SUM(CASE WHEN type = 'electricity' THEN consumption ELSE 0 END) as electricity_usage") // Sum electricity
            )
            ->groupBy('year', 'month') // Group by time only
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->get();

        // 3. Calculate bills for each month
        foreach ($summary as $data) {
            // Water Bill = Usage * Price (if settings exist)
            $data->water_bill = $settings ? ($data->water_usage * $settings->price_water) : 0;
            // Electricity Bill = Usage * Price
            $data->electricity_bill = $settings ? ($data->electricity_usage * $settings->price_electricity) : 0;
            // Total = Water Bill + Electricity Bill
            $data->total_bill = $data->water_bill + $data->electricity_bill;
        }

        return view('summary', compact('summary')); // Return view


    }
}

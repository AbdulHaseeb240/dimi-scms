<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\PetrolPrice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class PetrolPriceController extends Controller
{
    public function create()
    {
        try {
            // Fetch all petrol prices from the database
            $petrol_prices = PetrolPrice::all();
    
            // Initialize date range for the current month
            $start = Carbon::now()->startOfMonth();
            $end = Carbon::now()->endOfMonth();
    
            $dates = [];
    
            for ($date = $start->copy(); $date->lte($end); $date->addDay()) {
                $dates[$date->format('Y-m-d')] = $date->format('D, d-M-Y');
            }
    
            
    
            return view('petrol-price', compact('dates', 'petrol_prices'));
    
        } catch (\Exception $e) {
            // Log the error for debugging
            Log::error('Error in Petrol price create function ' . $e->getMessage());
    
            // Redirect back with an error message
            return redirect()->back()->with('error', 'somthing went wrong');
        }
        
    }

    public function store(Request $request)
    {
    
        
        $petrol_prices = $request->input('price');
        $userId = Auth::id();

        foreach ($petrol_prices as $date => $price) {
            if (!empty($price)) {
                $carbonDate = Carbon::parse($date);
                $month = $carbonDate->format('m');
                $year = $carbonDate->format('Y');
                $ym_index = $year . $month;

                PetrolPrice::updateOrCreate(
                ['date' => $date],
                    [
                        'price' => $price,
                        'month' => $month,
                        'year' => $year,
                        'ym_index' => $ym_index,
                        'is_enable' => 1,
                        'created_by' => $userId,
                    ]
                );
            }
        }

        return redirect()->back()->with('success', 'Prices saved successfully!');
    }
}

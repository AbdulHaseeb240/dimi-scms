<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\PetrolPrice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\PetrolPrice\StorePetrolPriceRequest;

class PetrolPriceController extends Controller
{



    public function __construct()
    {
        // Permissions for 'petrol-price-list', 'petrol-price-create', 'petrol-price-edit', and 'petrol-price-delete'
        $this->middleware('permission:petrol-price-list|petrol-price-create|petrol-price-edit|petrol-price-delete', ['only' => ['index', 'store']]);

        // Specific permission for 'petrol-price-create'
        $this->middleware('permission:petrol-price-create', ['only' => ['create', 'store']]);

        // Specific permission for 'petrol-price-edit'
        $this->middleware('permission:petrol-price-edit', ['only' => ['edit', 'update']]);

        // Specific permission for 'petrol-price-delete'
        $this->middleware('permission:petrol-price-delete', ['only' => ['destroy']]);
    }
    public function index()
    {
        //
    }

    public function create(Request $request)
    {
        $allowedMonths = \App\Helpers\Helper::getCurrentAndNextMonthOptions();
        $selectedMonth = $request->input('selected_month', array_key_first($allowedMonths));
        if (!array_key_exists($selectedMonth, $allowedMonths)) {
            $selectedMonth = array_key_first($allowedMonths);
        }
        $year = now()->year;
        $petrol_prices = PetrolPrice::whereMonth('date', $selectedMonth)
            ->whereYear('date', $year)
            ->get();
        $start = Carbon::createFromDate($year, $selectedMonth, 1)->startOfMonth();
        $end = Carbon::createFromDate($year, $selectedMonth, 1)->endOfMonth();

        $dates = [];
        for ($date = $start->copy(); $date->lte($end); $date->addDay()) {
            $dates[$date->format('Y-m-d')] = $date->format('D, d-M-Y');
        }
        // dd($allowedMonths);
        if ($request->ajax()) {
            $html = view('petrol-price.create-petrol-price-partial', [
                'dates' => $dates,
                'petrol_prices' => $petrol_prices,
            ])->render();

            return response()->json([
                'html' => $html
            ]);
        }
        return view('petrol-price.create', [
            'dates' => $dates,
            'petrol_prices' => $petrol_prices,
            'month_options' => $allowedMonths,
            'selected_month' => $selectedMonth
        ]);

    }

    public function store(StorePetrolPriceRequest $request)
    {
        try {
            $petrol_prices = $request->input('price');
            $selectedMonth = $request->input('selected_month');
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
                            'updated_by' => $userId,
                            'deleted_by' => $userId,
                        ]
                    );
                }
            }
            return redirect()->route('petrol-price.list', [
                'selected_month' => $selectedMonth
            ])->with('success', 'Prices saved successfully!');

        } catch (\Exception $e) {
            Log::error('Error in Petrol price store function: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

}

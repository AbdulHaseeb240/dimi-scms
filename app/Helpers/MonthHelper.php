<?php

namespace App\Helpers;

use Carbon\Carbon;

class MonthHelper
{
    public static function getCurrentAndNextMonthOptions()
    {
        $currentMonth = Carbon::now();
        $nextMonth = Carbon::now()->addMonth();

        return [
            $currentMonth->month => $currentMonth->format('F'),
            $nextMonth->month => $nextMonth->format('F')
        ];
    }
}

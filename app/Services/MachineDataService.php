<?php

namespace App\Services;

use App\Models\Rolling;
use App\Models\CuringHouse;
use App\Models\CuringArea;
use App\Models\ResetTime;
use App\Models\Drum;
use Carbon\Carbon;

class MachineDataService
{
    public function getIndexData()
    {
        for ($id = 1; $id <= 10; $id++) {
            $nt = Rolling::where('curing_house_id', $id)
                ->where('status', 0)
                ->selectRaw('SUM(CASE WHEN remaining > 0 THEN remaining ELSE weight_to_roll END) AS total_weight')
                ->value('total_weight');

            CuringHouse::where('id', $id)->update(['containing' => $nt]);
        }

        $rollings = Rolling::orderBy('date', 'asc')->get();
        $houses_containing = CuringHouse::where('containing', '>', 0)->get();
        $houses = CuringHouse::all();
        $areas = CuringArea::whereIn('code', ['NLTMMD', 'MDBH', 'MDCR'])->get();

        $reset = ResetTime::first();

        $drums = Drum::orderBy('date', 'desc')->limit(10)->get();

        $drums_per_day_3tan = Drum::select('date')
            ->selectRaw('COUNT(*) as total_number')
            ->where('link', 3)->where('date', now()->format('Y/m/d'))
            ->groupBy('date')
            ->orderBy('date', 'desc')
            ->get()
            ->map(function ($item) {
                return [
                    'date' => $item->date,
                    'total_number' => $item->total_number,
                ];
            });

        $drums_per_day_6tan = Drum::select('date')
            ->selectRaw('COUNT(*) as total_number')
            ->where('link', 6)->where('date', now()->format('Y/m/d'))
            ->groupBy('date')
            ->orderBy('date', 'desc')
            ->get()
            ->map(function ($item) {
                return [
                    'date' => $item->date,
                    'total_number' => $item->total_number,
                ];
            });

        $reset_time = ResetTime::first()->time;
        list($resetHour, $resetMinute) = explode(':', $reset_time);

        $currentTime = Carbon::now();
        $today = Carbon::today();
        $yesterday = Carbon::yesterday();

        if ($currentTime->hour < $resetHour || ($currentTime->hour == $resetHour && $currentTime->minute < $resetMinute)) {
            $date = $yesterday->format('d/m/Y');
        } else {
            $date = $today->format('d/m/Y');
        }

        return compact(
            'areas',
            'houses_containing',
            'reset',
            'rollings',
            'drums',
            'drums_per_day_3tan',
            'houses',
            'drums_per_day_6tan',
            'date',
            'drums'
        );
    }
}

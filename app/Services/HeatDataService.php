<?php

namespace App\Services;

use App\Models\Rolling;
use App\Models\CuringHouse;
use App\Models\CuringArea;
use App\Models\ResetTime;
use App\Models\Drum;
use Carbon\Carbon;

class HeatDataService
{
    public function getIndexData()
    {
        $rollings = Rolling::all();
        $drums = Drum::whereIn('status', [0, 2, 3])->get();
        $drums_handled = Drum::where('status', 1)
            ->doesntHave('bale')
            ->orderBy('date', 'desc')
            ->get();

        $drums_per_day = Drum::where('status', 0)->select('date')
            ->selectRaw('COUNT(*) as total_number')
            ->groupBy('date')
            ->orderBy('date', 'desc')
            ->get()
            ->map(function ($item) {
                return [
                    'date' => $item->date,
                    'total_number' => $item->total_number,
                ];
            });

        return compact('rollings', 'drums', 'drums_per_day', 'drums_handled');
    }
}

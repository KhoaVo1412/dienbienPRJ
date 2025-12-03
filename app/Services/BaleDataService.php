<?php

namespace App\Services;

use App\Models\Bale;
use App\Models\Rolling;
use App\Models\CuringHouse;
use App\Models\CuringArea;
use App\Models\ResetTime;
use App\Models\Drum;
use Carbon\Carbon;

class BaleDataService
{
    public function getIndexData()
    {
        ini_set('memory_limit', '512M');
        ini_set('max_execution_time', 300);

        $drums = Drum::where('status', 5)->where('baled', null)->orderBy('date', 'desc')->get();
        $bales = Bale::all();

        return compact('drums', 'bales');
    }
}

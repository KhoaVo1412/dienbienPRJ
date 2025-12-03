<?php

namespace App\Services;

use App\Models\Batch;
use App\Models\Drum;
use Carbon\Carbon;

class BatchDataService
{
    public function getIndexData()
    {
        $drumsWithBatches = Drum::has('batches')->limit(10)->get();
        $drumsWithoutBatches = Drum::doesntHave('batches')->where('baled', 1)->limit(10)->get();

        $currentMonth = Carbon::now()->format('Y-m');

        $lastBatch = Batch::where('date', 'like', $currentMonth . '%')
            ->orderBy('batch_number', 'desc')
            ->first();

        $CRCK_batches = Batch::with('company')
            ->selectRaw('company_id, COUNT(*) as total_batches')
            ->where('company_id', 2)
            ->where('date', 'like', $currentMonth . '%')
            ->groupBy('company_id')
            ->first();

        $BHCK_batches = Batch::with('company')
            ->selectRaw('company_id, COUNT(*) as total_batches')
            ->where('company_id', 1)
            ->where('date', 'like', $currentMonth . '%')
            ->groupBy('company_id')
            ->first();

        $TNSR_batches = Batch::with('company')
            ->selectRaw('company_id, COUNT(*) as total_batches')
            ->where('company_id', 8)
            ->where('date', 'like', $currentMonth . '%')
            ->groupBy('company_id')
            ->first();

        $startIndex = $lastBatch ? $lastBatch->batch_number : 0;

        return compact(
            'drumsWithoutBatches',
            'drumsWithBatches',
            'startIndex',
            'CRCK_batches',
            'BHCK_batches',
            'TNSR_batches'
        );
    }
}

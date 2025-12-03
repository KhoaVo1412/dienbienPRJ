<?php

namespace App\Http\Controllers;

use App\Exports\BatchesExport;
use App\Models\Batch;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class BatchesEpController extends Controller
{
    public function index()
    {
        return view('admin.batches_ep.index');
    }

    public function exportEp(Request $request)
    {
        $start_date = $request->start_date;
        $link = $request->link;
        $query = Batch::query();
        if (strlen($start_date) == 4) {
            $query = Batch::whereYear('date', $start_date);
        } elseif (strlen($start_date) == 7) {
            $query = Batch::whereMonth('date', substr($start_date, 5, 2))
                ->whereYear('date', substr($start_date, 0, 4));
        } elseif (strlen($start_date) == 10) {
            $query = Batch::whereDate('date', $start_date);
        } elseif (strlen($start_date) == 8 && substr($start_date, 5, 2) == '00') {
            $query = Batch::whereYear('date', substr($start_date, 0, 4))
                ->whereMonth('date', substr($start_date, 5, 2));
        } elseif (strlen($start_date) == 7 && substr($start_date, 6, 1) == '0') {
            $query = Batch::whereYear('date', substr($start_date, 0, 4))
                ->whereMonth('date', substr($start_date, 5, 2));
        } elseif (strlen($start_date) == 2) {
            $query = Batch::whereDay('date', $start_date);
        } else {
            return redirect()->back()->with('error', 'Dữ liệu không hợp lệ.');
        }
        if ($link) {
            $query->where('link', $link);
        }

        $filteredBatches = $query->get();
        if ($filteredBatches->isEmpty()) {
            return redirect()->back()->with('error', 'Không có dữ liệu trong khoảng thời gian này.');
        }
        return Excel::download(new BatchesExport($filteredBatches), 'Data_Lô_' . $start_date . '_DâyChuyền_' . $link . '.xlsx');
    }
}

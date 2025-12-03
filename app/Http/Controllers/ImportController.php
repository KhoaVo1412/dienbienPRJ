<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\IOFactory;
use App\Models\Drum;
use Carbon\Carbon;

class ImportController extends Controller
{
    public function importAndUpdate(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv',
        ]);

        $file = $request->file('file');
        $reader = IOFactory::createReaderForFile($file);
        $spreadsheet = $reader->load($file);

        $sheet = $spreadsheet->getActiveSheet();
        $rows = $sheet->toArray();

        foreach ($rows as $row) {

            if (!empty(array_filter($row))) {
                $drum = Drum::find($row[0]); 

                if ($drum) {
     
                    $heatedEnd = Carbon::parse($row[12])->format('Y-m-d') . ' ' . str_pad($row[10], 2, '0', STR_PAD_LEFT) . ':' . str_pad($row[11], 2, '0', STR_PAD_LEFT) . ':00';
                    $heatedStart = Carbon::parse($row[6])->format('Y-m-d') . ' ' . str_pad($row[4], 2, '0', STR_PAD_LEFT) . ':' . str_pad($row[5], 2, '0', STR_PAD_LEFT) . ':00';

                    $drum->heated_end = $heatedEnd;
                    $drum->heated_start = $heatedStart;
                    $drum->time_to_dry = $row[9];
                    $drum->temp = $row[7];
                    $drum->temp2 = $row[8];
                    $drum->note = $row[13];

                    $heatedDate = Carbon::parse($drum->heated_end)->copy();
                    $time = $heatedDate->copy()->subMinutes(390);
                    $originalDate = $heatedDate->copy()->startOfDay();


                    if ($time->startOfDay()->lt($originalDate)) {

                        $drum->heated_date = $heatedDate->copy()->subDay()->format('Y-m-d H:i:s');
                        
                    } 
                    else {
                        
                        $drum->heated_date = $drum->heated_end;
                    }
                    $drum->save();
                }
            }
        }

        return redirect()->back()->with('success', 'Dữ liệu đã được nhập và cập nhật thành công.');
    }

}
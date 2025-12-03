<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CuringHouse;
use App\Models\CuringArea;
use App\Models\Rolling;
use Illuminate\Http\Request;
use App\Models\Drum;
use App\Models\DrumPerDay;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Models\ResetTime;
use Illuminate\Support\Facades\Gate;

use Yajra\DataTables\Facades\DataTables;

use Maatwebsite\Excel\Facades\Excel;
use App\Exports\DrumsExport;
use App\Services\MachineDataService;
use PhpOffice\PhpSpreadsheet\IOFactory;


class MachineController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    protected $machineDataService;

    public function __construct(MachineDataService $machineDataService)
    {
        $this->machineDataService = $machineDataService;
    }
    public function index()
    {
        $data = $this->machineDataService->getIndexData();

        if (Gate::allows('6t') || Gate::allows('admin') || Gate::allows('3t')) {
            return view('admin.machine.index', $data);
        } else {
            abort(403, 'Bạn không có quyền truy cập.');
        }
    }
    public function getDataGiaconghat(Request $request)
    {
        $gchat = Drum::with(['bale', 'batches', 'rolling', 'curing_house'])
            ->select([
                'id',
                'name',
                'date',
                'status',
                'time',
                'heated_start',
                'link',
                'thickness',
                'trang_thai_com',
                'impurity_removing',
                'supervisor',
                'rolling_code',
                'curing_house_id',
                'curing_area_id',
                'location'
            ]);

        // Lọc theo ngày
        if ($request->filled('date')) {
            $date = \Carbon\Carbon::createFromFormat('d-m-Y', $request->date)->format('Y-m-d');
            $gchat->whereDate('date', $date);
        }

        // Lọc theo khu vực sấy
        if ($request->filled('area')) {
            $gchat->where('curing_house_id', $request->area);
        }

        // Lọc theo trạng thái
        if ($request->filled('status')) {
            switch ($request->status) {
                case 'cho':   // Chờ xử lý nhiệt
                    $gchat->where('status', 0);
                    break;
                case 'dang':  // Đang xử lý nhiệt
                    $gchat->where('status', 1);
                    break;
                case 'giao':  // Giao ca
                    $gchat->where('status', 2);
                    break;
                case 'doi':   // Đổi ca
                    $gchat->where('status', 3);
                    break;
                case 'da':    // Đã xử lý nhiệt (chưa ép kiện)
                    $gchat->where('status', 5)->whereDoesntHave('bale');
                    break;
                case 'ep':    // Đã ép kiện (chưa đóng lô)
                    $gchat->where('status', 5)->whereHas('bale')->whereDoesntHave('batches');
                    break;
                case 'lo':    // Đã đóng lô
                    $gchat->where('status', 5)->whereHas('bale')->whereHas('batches');
                    break;
            }
        }

        // Lọc theo link
        if ($request->filled('link')) {
            $gchat->where('link', $request->link);
        }

        // Trả về DataTables (phân trang tự động)
        return DataTables::eloquent($gchat)
            ->addColumn('rolling_date', function ($gchat) {
                return optional($gchat->rolling)->date
                    ? \Carbon\Carbon::parse($gchat->rolling->date)->format('d-m-Y')
                    : '';
            })
            ->addColumn('house_code', function ($gchat) {
                if ($gchat->curing_house) {
                    return $gchat->curing_house->code . ($gchat->location ? '-' . $gchat->location : '');
                } elseif ($gchat->curing_area) {
                    return $gchat->curing_area->code . ($gchat->location ? '-' . $gchat->location : '');
                }
                return '';
            })
            ->editColumn('heated_start', function ($gchat) {
                return $gchat->heated_start
                    ? \Carbon\Carbon::parse($gchat->heated_start)->format('H:i')
                    : '';
            })
            ->editColumn('date', function ($gchat) {
                return $gchat->date
                    ? \Carbon\Carbon::parse($gchat->date)->format('d-m-Y')
                    : '';
            })
            ->make(true);
    }


    // public function getDataGiaconghat(Request $request)
    // {
    //     $gchat = Drum::with(['bale', 'batches', 'rolling', 'curing_house'])
    //         ->select([
    //             'id',
    //             'name',
    //             'date',
    //             'status',
    //             'time',
    //             'heated_start',
    //             'link',
    //             'thickness',
    //             'trang_thai_com',
    //             'impurity_removing',
    //             'supervisor',
    //             'rolling_code',
    //             'curing_house_id',
    //             'curing_area_id',
    //             'location'
    //         ]);

    //     // dd($request->date);

    //     if ($request->has('date') && $request->date) {
    //         $date = \Carbon\Carbon::createFromFormat('d-m-Y', $request->date)->format('Y-m-d');
    //         $gchat->where('date', $date);
    //     }

    //     if ($request->has('area') && $request->area) {
    //         $gchat->where('curing_house_id', $request->area);
    //     }

    //     if ($request->has('status') && $request->status) {
    //         switch ($request->status) {
    //             case 'cho':
    //                 // Trạng thái Chờ xử lý nhiệt
    //                 $gchat->where('status', 0);
    //                 break;
    //             case 'da':
    //                 // Trạng thái Đã xử lý nhiệt
    //                 $gchat->where('status', 5)->whereDoesntHave('bale');
    //                 break;
    //             case 'dang':
    //                 // Trạng thái Đang xử lý nhiệt
    //                 $gchat->where('status', 1);
    //                 break;
    //             case 'giao':
    //                 // Trạng thái Giao ca
    //                 $gchat->where('status', 2);
    //                 break;
    //             case 'doi':
    //                 // Trạng thái Đổi ca
    //                 $gchat->where('status', 3);
    //                 break;
    //             case 'ep':
    //                 // Trạng thái Đã ép kiện
    //                 $gchat->where('status', 5)->whereHas('bale')->whereDoesntHave('batches');
    //                 break;
    //             case 'lo':
    //                 // Trạng thái Đã đóng lô
    //                 $gchat->where('status', 5)->whereHas('bale')->whereHas('batches');
    //                 break;
    //             default:
    //                 break;
    //         }
    //     }

    //     if ($request->has('link') && $request->link) {
    //         $gchat->where('link', $request->link);
    //     }

    //     // dd($gchat->rolling);

    //     $result = $gchat->get();



    //     return DataTables::of($result)
    //         ->addColumn('rolling_date', function ($gchat) {
    //             return $gchat->rolling ? \Carbon\Carbon::parse($gchat->rolling->date)->format('d-m-Y') : '';
    //         })
    //         ->addColumn('house_code', function ($gchat) {
    //             if ($gchat->curing_house) {
    //                 return $gchat->curing_house->code . ($gchat->location ? "-" . $gchat->location : "");
    //             } else {
    //                 return $gchat->curing_area->code . ($gchat->curing_area->location ? "-" . $gchat->location : "");
    //             }
    //         })
    //         // ->editColumn('date', function ($gchat) {
    //         //     return \Carbon\Carbon::parse($gchat->date)->format('d-m-Y'); 
    //         // })
    //         ->editColumn('heated_start', function ($gchat) {
    //             return $gchat->heated_start ? \Carbon\Carbon::parse($gchat->heated_start)->format('H:i') : "";
    //         })
    //         ->editColumn('date', function ($gchat) {
    //             return \Carbon\Carbon::parse($gchat->date)->format('d-m-Y');
    //         })
    //         ->make(true);
    // }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $reset_time = ResetTime::first()->time;
        list($resetHour, $resetMinute) = explode(':', $reset_time);

        // dd($request->all());

        $currentTime = Carbon::now();
        $today = Carbon::today();
        $yesterday = Carbon::yesterday();


        if ($currentTime->hour < $resetHour || ($currentTime->hour == $resetHour && $currentTime->minute < $resetMinute)) {
            $date = $yesterday->format('Y/m/d');
        } else {
            $date = $today->format('Y/m/d');
        }

        $existingDrumsCount = Drum::whereDate('date', $request->date)->where('link', $request->input('link'))->count();

        $maxDrumsPerDay = 0;

        if ($request->link == '6') {
            $maxDrumsPerDay = 350;
        } elseif ($request->link == '3') {
            $maxDrumsPerDay = 170;
        }

        $totalDrumsAfterInsert = $existingDrumsCount + $request->input('drums');

        if ($totalDrumsAfterInsert > $maxDrumsPerDay) {
            return redirect()->back()->with('roll_fail', 'Vượt quá giới hạn số thùng trong ngày cho dây chuyền ' . $request->link . 'T (tối đa ' . $maxDrumsPerDay . ' thùng/ngày)');
        }

        $startNumber = $existingDrumsCount + 1;

        $drumsCount = $request->input('drums');

        if ($request->curing_house == 11 || $request->curing_house == 21 || $request->curing_house == 22) {
            $area = CuringArea::where('id', $request->curing_house)->first();
            // dd($area);
            if ($area) {
                if ($request->weight > $area->containing) {
                    return redirect()->back()->with('roll_fail', 'Khối lượng gia công lớn hơn khối lượng hiện có');
                }
                $area->containing -= $request->weight;
                $area->save();
            }
        }

        // $current_drum = Drum::where('date', $request->date)->orderBy('id', 'desc')->first();

        // $current_time = $current_drum ? date('H:i:s', strtotime($current_drum->time) + $request->duration * 60) : $request->time ;


        for ($i = $startNumber; $i < $startNumber + $drumsCount; $i++) {

            $drum = new Drum();
            if ($request->curing_house == 11 || $request->curing_house == 21 || $request->curing_house == 22) {
                $drum->curing_area_id = $request->curing_house;
            } else {
                $drum->curing_house_id = $request->curing_house;
            }

            $drum->link = $request->input('link');
            $drum->date = $request->date;
            // $drum->time = $current_time;

            $drum->impurity_removing = $request->input('impurity_removing');
            $drum->thickness = $request->input('thickness');
            $drum->trang_thai_com = $request->input('trang_thai_com');
            $drum->code = now()->timestamp . '_' . $request->input('link') . $i;
            $drum->name = $i;
            $drum->location = $request->location;
            $drum->rolling_code = $request->rolling_code;
            $drum->supervisor = Auth::user()->name;

            // $current_time = date('H:i:s', strtotime($current_time) + $request->duration * 60);

            $drum->save();
        }

        if ($request->rolling_code) {

            $weight = Rolling::findOrFail($request->rolling_code);

            if ($weight->remaining == null) {
                $weight->remaining = $weight->weight_to_roll - $request->weight;
            } else {
                $weight->remaining -= $request->weight;
            }

            if ($weight->remaining !== null && $weight->remaining == 0) {
                $weight->status = 1;
            }

            $weight->save();

            $house = $weight->house;

            $house->containing -= $request->weight;

            $house->save();
        }

        return redirect()->back()->with('success', 'Thành công');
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
        $item = Drum::findOrFail($id);

        if ($item && $item->status == 0) {
            $item->delete();
        }

        return redirect()->route('machining.index')->with('delete_success', 'Xóa thành công');
    }

    public function delete_items(Request $request)
    {

        $items = explode(',', $request->drums);
        // dd($items);
        foreach ($items as $item) {

            $drum = Drum::findOrFail($item);
            if (!$drum->batches->isEmpty()) {
                return redirect()->back()->with('roll_fail', 'Không thể xóa các thùng đã đóng lô');
            }

            $drum->delete();
        }
        return redirect()->back()->with('delete_success', 'Xóa thành công');
    }

    public function getDrumDetails($id)
    {
        $drum = Drum::find($id);
        return response()->json($drum);
    }





    public function updateDrumDetails(Request $request)
    {

        $drums = explode(',', $request->drumsEdit);

        foreach ($drums as $drumId) {
            $drum = Drum::find($drumId);

            // dd($drum->batches);

            if ($drum && $drum->batches()->count() == 0) {

                if ($request->filled('link')) {
                    $drum->link = $request->link;
                }

                // if ($request->filled('curing_house')) {
                //     $drum->curing_house_id = $request->curing_house;
                // }

                if ($request->filled('impurity_removing')) {
                    $drum->impurity_removing = $request->impurity_removing;
                }

                if ($request->filled('thickness')) {
                    $drum->thickness = $request->thickness;
                }

                if ($request->filled('trang_thai_com')) {
                    $drum->trang_thai_com = $request->trang_thai_com;
                }

                $drum->save();
            } else {
                return redirect()->back()->with('roll_fail', 'Không thể chỉnh sửa các thùng đã có lô');
            }
        }

        return redirect()->back()->with('success', 'Chỉnh sửa thành công');
    }

    public function importAndUpdate(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv',
        ]);

        $file = $request->file('file');
        $reader = IOFactory::createReaderForFile($file);
        $spreadsheet = $reader->load($file);

        $sheet = $spreadsheet->getActiveSheet();
        // $rows = $sheet->toArray();
        $rows = array_slice($sheet->toArray(), 1);

        foreach ($rows as $row) {

            if (!empty(array_filter($row))) {

                // dd($row[1]);

                $drum = Drum::find($row[0]);

                if ($drum) {

                    $drum->time = $row[3];
                    $drum->date = \Carbon\Carbon::parse($row[1])->format('Y-m-d');
                    $drum->name = $row[2];
                    $drum->thickness = $row[5];
                    $drum->trang_thai_com = $row[6];
                    $drum->impurity_removing = $row[7];


                    $roll = Rolling::find($row[4]);

                    if ($roll) {

                        $drum->rolling_code = $row[4];
                    } else {
                        return redirect()->back()->with('roll_fail', 'Ngày cán vắt ko tồn tại');
                    }

                    $drum->save();
                }
            }
        }

        return redirect()->back()->with('success', 'Dữ liệu đã được nhập và cập nhật thành công.');
    }

    public function drumManuallyDownload(Request $request)
    {
        $date = $request->input('date');
        $link = $request->input('link');


        // dd($date, $link, Drum::where('date', Carbon::parse($date)->format('Y-m-d'))  
        //             ->where('link', $link)
        //             ->select(
        //                 'id', 
        //                 'date', 
        //                 'name', 
        //                 'time',
        //                 'rolling_code', 
        //                 'thickness',
        //                 'trang_thai_com',
        //                 'impurity_removing', 

        //             )
        //             ->get());

        return Excel::download(new DrumsExport($date, $link), 'giaconghat_data.xlsx');
    }
}

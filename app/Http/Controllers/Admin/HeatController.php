<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Rolling;
use App\Models\Drum;
use App\Models\ResetTime;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use PhpOffice\PhpSpreadsheet\IOFactory;

use Yajra\DataTables\Facades\DataTables;

use Maatwebsite\Excel\Facades\Excel;
use App\Exports\DrumsExportHeat;
use App\Services\HeatDataService;

class HeatController extends Controller
{
    protected $heatDataService;

    public function __construct(HeatDataService $heatDataService)
    {
        $this->heatDataService = $heatDataService;
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = $this->heatDataService->getIndexData();

        if (Gate::allows('6t') || Gate::allows('admin') || Gate::allows('3t')) {
            return view('admin.heat.index', $data);
        } else {
            abort(403, 'Bạn không có quyền truy cập.');
        }
    }

    public function getDataNhiet(Request $request)
    {
        $gchat = Drum::with(['bale', 'batches', 'rolling', 'curing_house'])
            ->select([
                'id',
                'name',
                'date',
                'status',
                'heated_start',
                'heated_date',
                'heated_end',
                'temp',
                'temp2',
                'link',
                'oven',
                'curing_house_id',
                'curing_area_id',
                'supervisor',
                'thickness',
                'trang_thai_com',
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
            ->editColumn('heated_end', function ($gchat) {
                return $gchat->heated_end
                    ? \Carbon\Carbon::parse($gchat->heated_end)->format('H:i')
                    : '';
            })
            ->editColumn('heated_date', function ($gchat) {
                return $gchat->heated_date
                    ? \Carbon\Carbon::parse($gchat->heated_date)->format('d-m-Y')
                    : '';
            })
            ->editColumn('date', function ($gchat) {
                return $gchat->date
                    ? \Carbon\Carbon::parse($gchat->date)->format('d-m-Y')
                    : '';
            })
            ->make(true);
    }

    // public function getDataNhiet(Request $request)
    // {
    //     $gchat = Drum::with(['bale', 'batches', 'rolling', 'curing_house']) 
    //         ->whereIn('status', [0, 2, 3])
    //         ->select([
    //             'id',
    //             'name',               
    //             'date',               
    //             'status',             
    //             'heated_start',            
    //             'heated_date',            
    //             'heated_end',               
    //             'temp',               
    //             'temp2',               
    //             'link',          
    //             'oven',
    //             'curing_house_id',        
    //             'curing_area_id',        
    //             'supervisor',     
    //             'thickness',     
    //             'trang_thai_com',     

    //         ]);

    //     if ($request->has('date') && $request->date) {
    //         $date = \Carbon\Carbon::createFromFormat('d-m-Y', $request->date)->format('Y-m-d');
    //         $gchat->where('date', $date);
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
    //         // ->addColumn('rolling_date', function ($gchat) {
    //         //     return $gchat->rolling ? \Carbon\Carbon::parse($gchat->rolling->date)->format('d-m-Y') : '';
    //         // })
    //         ->addColumn('house_code', function ($gchat) {
    //             return $gchat->curing_house ? $gchat->curing_house->code : '';
    //         })
    //         // ->editColumn('date', function ($gchat) {
    //         //     return \Carbon\Carbon::parse($gchat->date)->format('d-m-Y'); 
    //         // })
    //         ->editColumn('heated_start', function ($gchat) {
    //             return \Carbon\Carbon::parse($gchat->heated_start)->format('H:i'); 
    //         })
    //         ->editColumn('heated_end', function ($gchat) {
    //             return \Carbon\Carbon::parse($gchat->heated_end)->format('H:i'); 
    //         })
    //         ->editColumn('heated_date', function ($gchat) {
    //             return \Carbon\Carbon::parse($gchat->heated_date)->format('d-m-Y'); 
    //         })
    //         ->editColumn('date', function ($gchat) {
    //             return \Carbon\Carbon::parse($gchat->date)->format('d-m-Y');
    //         })
    //         ->make(true);
    // }

    public function getDataNhiet2(Request $request)
    {
        $gchat = Drum::with(['bale', 'batches', 'rolling', 'curing_house'])
            ->whereIn('status', [1])
            ->doesntHave('bale')
            ->select([
                'id',
                'name',
                'date',
                'status',
                'heated_start',
                'heated_date',
                'heated_end',
                'temp',
                'temp2',
                'time',
                'time_to_dry',
                'link',
                'note',
                'state',
                'validation',
                'oven',
                'curing_house_id',
                'curing_area_id',
                'supervisor',
                'thickness',
                'trang_thai_com',

            ]);

        if ($request->has('date') && $request->date) {
            $date = \Carbon\Carbon::createFromFormat('d-m-Y', $request->date)->format('Y-m-d');
            $gchat->where('date', $date);
        }

        if ($request->has('link') && $request->link) {
            $gchat->where('link', $request->link);
        }

        // dd($gchat->rolling);

        $result = $gchat->get();

        return DataTables::of($result)
            ->addColumn('house_code', function ($gchat) {
                return $gchat->curing_house ? $gchat->curing_house->code : '';
            })

            ->editColumn('heated_start', function ($gchat) {
                return $gchat->heated_start ? \Carbon\Carbon::parse($gchat->heated_start)->format('H:i') : "";
            })
            ->editColumn('time', function ($gchat) {
                return $gchat->time ? \Carbon\Carbon::parse($gchat->time)->format('H:i') : "";
            })
            ->addColumn('end_time', function ($gchat) {
                return $gchat->heated_end ? \Carbon\Carbon::parse($gchat->heated_end)->format('H:i') : "";
            })
            ->editColumn('heated_date', function ($gchat) {
                return $gchat->heated_date ? \Carbon\Carbon::parse($gchat->heated_date)->format('d/m/Y') : "";
            })
            ->editColumn('date', function ($gchat) {
                return \Carbon\Carbon::parse($gchat->date)->format('d-m-Y');
            })
            ->make(true);
    }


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
        $data = $request->all();
        $ids = explode(',', $data['drums']);


        $link = $data['oven'] == 1 || $data['oven'] == 2 ? 6 : 3;


        $drums_giao_6tan_oven1 = Drum::where('giao_ca', 1)->where('status', 2)->orderBy('id', 'asc')->get();
        $drums_giao_6tan_oven2 = Drum::where('giao_ca', 2)->where('status', 2)->orderBy('id', 'asc')->get();
        $drums_giao_3tan_oven3 = Drum::where('giao_ca', 3)->where('status', 2)->orderBy('id', 'asc')->get();

        // dd($drums_giao_3tan_oven3->count());

        // $skip = 0;

        $lastHeatedStart = Carbon::createFromFormat('H:i Y-m-d', $request->time_start . ' ' . $request->date);

        $current_drum = Drum::where('date', $request->date)->where('link', $link)->where('oven', $data['oven'])->orderBy('id', 'desc')->first();

        $current_time = $current_drum ? date('H:i:s', strtotime($current_drum->time) + $request->duration * 60) : $request->time;


        foreach ($ids as $index => $id) {
            $drum = Drum::findOrFail($id);

            if ($drum->status == 0) {

                $drum->status = 1;

                $drum->time = $current_time;

                $drum->temp = $data['temp'];
                $drum->temp2 = $data['temp2'];
                $drum->oven = $data['oven'];
                $drum->state = $data['state'];
                $drum->validation = $data['validation'];
                $drum->time_to_dry = $data['time_to_dry'];
                $drum->heated_start = $lastHeatedStart;


                if ($drum->oven == 1 && $drums_giao_6tan_oven1->isNotEmpty()) {

                    if ($drums_giao_6tan_oven1->count() < 32) {

                        $skip = 32 - $drums_giao_6tan_oven1->count();

                        if ($index >= $skip) {
                            $drum_out = $drums_giao_6tan_oven1->shift();
                        }
                    } else {
                        $drum_out = $drums_giao_6tan_oven1->shift();
                    }
                } elseif ($drum->oven == 2 && $drums_giao_6tan_oven2->isNotEmpty()) {

                    if ($drums_giao_6tan_oven2->count() < 32) {

                        $skip = 32 - $drums_giao_6tan_oven2->count();

                        if ($index >= $skip) {
                            $drum_out = $drums_giao_6tan_oven2->shift();
                        }
                    } else {
                        $drum_out = $drums_giao_6tan_oven2->shift();
                    }
                } elseif ($drum->oven == 3 && $drums_giao_3tan_oven3->isNotEmpty()) {

                    if ($drums_giao_3tan_oven3->count() < 30) {

                        $skip = 30 - $drums_giao_3tan_oven3->count();

                        if ($index >= $skip) {
                            $drum_out = $drums_giao_3tan_oven3->shift();
                        }
                    } else {
                        $drum_out = $drums_giao_3tan_oven3->shift();
                    }
                }


                if (isset($drum_out)) {
                    $drum_out->heated_end = $lastHeatedStart;
                    $drum_out->heated_date = $lastHeatedStart;

                    $heatedEnd = Carbon::parse($drum_out->heated_end)->copy();
                    $time = $heatedEnd->copy()->subMinutes(390);
                    $originalDate = $heatedEnd->copy()->startOfDay();


                    if ($time->startOfDay()->lt($originalDate)) {
                        $drum_out->heated_date = $heatedEnd->copy()->subDay()->format('Y-m-d H:i:s');
                    }

                    $drum_out->status = 1;
                    $drum_out->giao_ca = null;
                    $drum_out->note = 'nhận ca';
                    $drum_out->save();
                }


                $heatedEnd = $drum->link == 3
                    ? $lastHeatedStart->copy()->addMinutes(+$data['time_to_dry'] * 30)
                    : $lastHeatedStart->copy()->addMinutes(+$data['time_to_dry'] * 32);

                $drum->heated_end = $heatedEnd;
                $drum->heated_date = $heatedEnd->copy();


                $current_time = date('H:i:s', strtotime($current_time) + $request->duration * 60);
                $drum->save();

                $lastHeatedStart->addMinutes(+$data['time_to_dry']);
            }
        }


        if ($request->padding_drum) {
            $paddingDrums = [];


            if ($drum->oven == 1 && $drums_giao_6tan_oven1->count() >= $request->padding_drum) {
                $paddingDrums = $drums_giao_6tan_oven1->splice(0, $request->padding_drum);
            } elseif ($drum->oven == 2 && $drums_giao_6tan_oven2->count() >= $request->padding_drum) {
                $paddingDrums = $drums_giao_6tan_oven2->splice(0, $request->padding_drum);
            } elseif ($drum->oven == 3 && $drums_giao_3tan_oven3->count() >= $request->padding_drum) {
                $paddingDrums = $drums_giao_3tan_oven3->splice(0, $request->padding_drum);
            } else {
                return redirect()->back()->with('roll_fail', 'Không đủ thùng!');
            }


            foreach ($paddingDrums as $paddingDrum) {
                $paddingDrum->heated_end = $lastHeatedStart;
                $paddingDrum->heated_date = $lastHeatedStart;

                $heatedEnd = Carbon::parse($paddingDrum->heated_end)->copy();
                $time = $heatedEnd->copy()->subMinutes(390);
                $originalDate = $heatedEnd->copy()->startOfDay();


                if ($time->startOfDay()->lt($originalDate)) {
                    $paddingDrum->heated_date = $heatedEnd->copy()->subDay()->format('Y-m-d H:i:s');
                }
                $paddingDrum->status = 1;
                $paddingDrum->giao_ca = null;
                $paddingDrum->note = 'nhận ca (thùng rỗng)';

                $paddingDrum->save();

                $lastHeatedStart->addMinutes(+$data['time_to_dry']);
            }
        }


        foreach ($ids as $id) {
            $drum = Drum::findOrFail($id);
            $heatedEnd = Carbon::parse($drum->heated_end)->copy();
            $time = $heatedEnd->copy()->subMinutes(390);
            $originalDate = $heatedEnd->copy()->startOfDay();


            if ($time->startOfDay()->lt($originalDate)) {
                $drum->heated_date = $heatedEnd->copy()->subDay()->format('Y-m-d H:i:s');
            }

            $drum->save();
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

        if ($item) {
            $item->heated_date = null;
            $item->temp = null;
            $item->temp2 = null;
            $item->state = null;
            $item->validation = null;
            $item->time_to_dry = null;
            $item->oven = null;
            $item->heated_end = null;
            // $item->time = null;
            $item->heated_start = null;
            $item->heating_supervisor = null;
            $item->note = null;

            $item->status = 0;
            $item->save();
        }
        return redirect()->route('heat.index')->with('delete_success', 'Xóa thành công');
    }

    public function delete_items(Request $request)
    {
        // dd($request->all()); // Debugging output

        $items = explode(',', $request->drums);
        $action = $request->action;

        foreach ($items as $item) {
            $drum = Drum::findOrFail($item);

            if ($drum) {
                if ($action === 'delete') {
                    // Logic for delete action
                    $drum->heated_date = null;
                    $drum->temp = null;
                    $drum->temp2 = null;
                    $drum->state = null;
                    $drum->validation = null;
                    $drum->time_to_dry = null;
                    $drum->oven = null;
                    $drum->heated_end = null;
                    $drum->heated_start = null;
                    // $drum->time = null;
                    $drum->note = null;
                    $drum->heating_supervisor = null;
                    $drum->status = 0;
                } elseif ($action === 'done') {

                    // dd($request->all());
                    // $drums_giao_6tan_oven1 = Drum::where('giao_ca', 1)->where('status', 2)->orderBy('id', 'asc')->get();
                    // $drums_giao_6tan_oven2 = Drum::where('giao_ca', 2)->where('status', 2)->orderBy('id', 'asc')->get();
                    // $drums_giao_3tan_oven3 = Drum::where('giao_ca', 3)->where('status', 2)->orderBy('id', 'asc')->get();

                    // if($request->link == 3 && $drums_giao_3tan_oven3->isEmpty() ){
                    //     return redirect()->back()->with('roll_fail', 'Vui lòng giao ca trước khi hoàn tất xử lý');
                    // }
                    // elseif($request->link == 6 && ($drums_giao_6tan_oven1->isEmpty() || $drums_giao_6tan_oven2->isEmpty())){
                    //     return redirect()->back()->with('roll_fail', 'Vui lòng giao ca trước khi hoàn tất xử lý');
                    // }


                    $drum->status = 5;
                }

                $drum->save();
            }
        }

        if ($action === 'delete') {
            return redirect()->back()->with('delete_success', 'Xóa thành công');
        } elseif ($action === 'done') {
            return redirect()->back()->with('success', 'Xử lý nhiệt hoàn tất');
        }
    }


    public function adjustTime(Request $request)
    {

        if ($request->has('multi')) {
            $drum = Drum::findOrFail($request->drums);

            if ($request->has('adjust_time')) {

                $adjustDateTime = Carbon::parse($request->adjust_date)
                    ->setTimeFrom(Carbon::parse($request->adjust_time));

                $heatedStart = Carbon::parse($drum->heated_start);
                $differenceInMinutes = $heatedStart->diffInMinutes($adjustDateTime);


                $drum->heated_start = $adjustDateTime;
                $drum->heated_end = Carbon::parse($drum->heated_end)->addMinutes($differenceInMinutes);
                $drum->note = $request->reason;

                $drum->save();

                $this->updateNextDrums($drum, $request->line);
                $this->updateBeforeDrum($drum, $request->line);
            }

            if ($request->has('adjust_time_dry')) {
                $drum->time_to_dry = $request->adjust_time_dry;
                $drum->note = $request->reason;
                $drum->save();
                // dd($drum);

                $this->updateBeforeDrum($drum, $request->line);
                $this->updateNextDrums($drum, $request->line);
            }
        }

        $drums = Drum::all();
        foreach ($drums as $drum) {

            $heatedEnd = Carbon::parse($drum->heated_end)->copy();

            $time = $heatedEnd->copy()->subMinutes(390);

            $originalDate = $heatedEnd->copy()->startOfDay();


            if ($time->startOfDay()->lt($originalDate)) {

                $drum->heated_date = $heatedEnd->copy()->subDay()->format('Y-m-d H:i:s');
            }

            $drum->save();
        }

        return redirect()->back()->with('success', 'Điều chỉnh thành công');
    }


    private function updateNextDrums($drum, $line)
    {
        $nextDrums = Drum::where('id', '>', $drum->id)
            ->where('oven', $drum->oven)
            ->where('link', $line)
            ->whereNotIn('status', [0, 2, 3])
            ->orderBy('id', 'asc')
            ->get();

        foreach ($nextDrums as $index => $nextDrum) {
            $nextDrum->heated_start = $index == 0
                ? Carbon::parse($drum->heated_start)->addMinutes(+$drum->time_to_dry)
                : Carbon::parse($nextDrums[$index - 1]->heated_start)->addMinutes(+$nextDrums[$index - 1]->time_to_dry);

            $nextDrum->heated_end = $index == 0
                ? Carbon::parse($drum->heated_end)->addMinutes(+$drum->time_to_dry)
                : Carbon::parse($nextDrums[$index - 1]->heated_end)->addMinutes(+$nextDrums[$index - 1]->time_to_dry);

            $nextDrum->save();

            $this->updateBeforeDrum($nextDrum, $line);
        }
    }

    private function updateBeforeDrum($drum, $line)
    {
        if ($line == 3) {
            $beforeDrums = Drum::where('link', $drum->link)
                ->where('id', '<', $drum->id)
                ->where('oven', $drum->oven)
                ->whereNotIn('status', [0, 2, 3])
                ->orderBy('id', 'desc')
                ->take(30)
                ->get()
                ->reverse();

            if ($beforeDrums->first() != null && $beforeDrums->count() == 30) {

                $beforeDrums->first()->heated_end = $drum->heated_start;

                // $date = Carbon::parse($drum->heated_end)->copy()->subMinutes(390);

                // if ($date->isYesterday()) {
                //     $date = Carbon::parse($drum->heated_end)->copy()->subDay();
                // }

                // $beforeDrums->first()->heated_date = $date;
                $beforeDrums->first()->save();
            }
        } else {
            $beforeDrums = Drum::where('link', $drum->link)
                ->where('id', '<', $drum->id)
                ->where('oven', $drum->oven)
                ->whereNotIn('status', [0, 2, 3])
                ->orderBy('id', 'desc')
                ->take(32)
                ->get()
                ->reverse();

            if ($beforeDrums->first() != null && $beforeDrums->count() == 32) {
                $beforeDrums->first()->heated_end = $drum->heated_start;
                // $date = Carbon::parse($drum->heated_end)->copy()->subMinutes(390);

                // if ($date->isYesterday()) {
                //      $date = Carbon::parse($drum->heated_end)->copy()->subDay();
                // }

                // $beforeDrums->first()->heated_date = $date;
                $beforeDrums->first()->save();
            }
        }
    }

    public function giaoCa(Request $request)
    {

        $drumIds = explode(',', $request->input('drums')[0]);

        // dd($drumIds);

        if (empty($drumIds)) {
            return redirect()->back()->with('error', 'Không có thùng nào được chọn.');
        }

        // dd($drumIds);

        foreach ($drumIds as $drumId) {
            $drum = Drum::find($drumId);
            if ($drum->oven == 1) {
                $drum->giao_ca = 1;
            } elseif ($drum->oven == 2) {
                $drum->giao_ca = 2;
            } else {
                $drum->giao_ca = 3;
            }
            $drum->heated_end = null;
            $drum->status = 2;
            $drum->heated_date = null;
            $drum->save();
        }

        return redirect()->back()->with('success', 'Đã giao ca thành công.');
    }


    public function nhanCa(Request $request)
    {


        $drumIds = explode(',', $request->drum_ids);

        foreach ($drumIds as $id) {
            $drum = Drum::find($id);
            if ($drum) {

                if ($drum->status == 2 || $drum->status == 3) {

                    $drum->status = 1;
                    $drum->note = 'nhận ca';

                    $drum->heated_end = null;
                    $drum->heated_date = null;

                    $drum->save();
                } else {
                    return redirect()->back()->with('roll_fail', 'Không nhận các thùng này');
                }
            }
        }

        return redirect()->back()->with('success', 'Nhận ca thành công.');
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
        $rows = $sheet->toArray();

        foreach ($rows as $row) {

            if (!empty(array_filter($row))) {
                $drum = Drum::find($row[0]);

                if ($drum) {

                    $heatedEnd = Carbon::parse($row[10])->format('Y-m-d') . ' ' . Carbon::parse($row[9])->format('H:i:s');
                    $heatedStart = Carbon::parse($row[5])->format('Y-m-d') . ' ' . Carbon::parse($row[4])->format('H:i:s');

                    $drum->heated_end = $heatedEnd;
                    $drum->heated_start = $heatedStart;
                    $drum->time_to_dry = $row[8];
                    $drum->temp = $row[6];
                    $drum->temp2 = $row[7];
                    $drum->note = $row[11];
                    $drum->time = $row[12];

                    $heatedDate = Carbon::parse($drum->heated_end)->copy();
                    $time = $heatedDate->copy()->subMinutes(390);
                    $originalDate = $heatedDate->copy()->startOfDay();


                    if ($time->startOfDay()->lt($originalDate)) {

                        $drum->heated_date = $heatedDate->copy()->subDay()->format('Y-m-d H:i:s');
                    } else {

                        $drum->heated_date = $drum->heated_end;
                    }
                    $drum->save();

                    if ($drum->batches) {
                        foreach ($drum->batches as $batch) {
                            $batch->date = $batch->drums->last()->heated_date;
                            $batch->save();
                        }
                    }
                }
            }
        }

        return redirect()->back()->with('success', 'Dữ liệu đã được nhập và cập nhật thành công.');
    }

    public function heatManuallyDownload(Request $request)
    {
        $date = $request->input('date');
        $oven = $request->input('oven');

        return Excel::download(new DrumsExportHeat($date, $oven), 'drums_data.xlsx');
    }
}

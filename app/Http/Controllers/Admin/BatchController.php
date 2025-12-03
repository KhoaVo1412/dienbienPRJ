<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Drum;
use App\Models\Bale;
use App\Models\Batch;
use App\Models\Warehouse;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

use Illuminate\Support\Facades\Gate;
use App\Models\Company;
use App\Models\Rubber;
use App\Models\Plot;
use App\Services\BatchDataService;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;


use Illuminate\Support\Facades\Http;

class BatchController extends Controller
{
    protected $batchDataService;

    public function __construct(BatchDataService $batchDataService)
    {
        $this->batchDataService = $batchDataService;
    }
    public function indexNew()
    {
        $data = $this->batchDataService->getIndexData();

        if (Gate::allows('6t') || Gate::allows('admin') || Gate::allows('3t')) {
            return view('admin.batch.package', $data);
        } else {
            abort(403, 'Bạn không có quyền truy cập.');
        }
    }
    public function index()
    {
        $drumsWithBatches = Drum::has('batches')->limit(10)->get();
        $drumsWithoutBatches = Drum::doesntHave('batches')->where('baled', 1)->limit(10)->get();


        // $batches = Batch::all();

        // dd($drumsWithoutBatches[0]->rolling->area);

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

        if (Gate::allows('6t') || Gate::allows('admin') || Gate::allows('3t')) {
            return view('admin.batch.package', compact('drumsWithoutBatches', 'drumsWithBatches', 'startIndex', 'CRCK_batches', 'BHCK_batches', 'TNSR_batches'));
        } else {
            abort(403, 'Bạn không có quyền truy cập.');
        }
    }

    public function list()
    {
        $date = now();

        $month = $date->month;
        $year = $date->year;

        $batches = Batch::whereMonth('date', $month)
            ->whereYear('date', $year)
            ->get();

        // dd($batches);

        return view('admin.batch.list', compact('batches'));
    }

    public function getDataDongGoi(Request $request)
    {
        $donggoi = Drum::with(['bale', 'batches', 'rolling'])
            ->whereIn('status', [5])
            ->whereHas('bale')
            ->doesntHave('batches')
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
                'time_to_dry',
                'rolling_code',
                'link',
                'note',
                'state',
                'validation',
                'oven',
                'bale_id',
                'curing_house_id',
                'curing_area_id',
                'supervisor',
                'thickness',
                'trang_thai_com',

            ]);

        // dd($donggoi->get());

        if ($request->has('date') && $request->date) {
            $date = \Carbon\Carbon::createFromFormat('d-m-Y', $request->date)->format('Y-m-d');
            $donggoi->whereDate('heated_date', $date);
        }

        if ($request->has('link') && $request->link) {
            $donggoi->where('link', $request->link);
        }

        if ($request->has('nongtruong') && $request->nongtruong) {

            $nt = $request->nongtruong;

            $donggoi->where(function ($query) use ($nt) {
                $query->whereHas('curing_house.curing_area', function ($query) use ($nt) {
                    $query->where('code', $nt);
                })
                    ->orWhereHas('curing_area', function ($query) use ($nt) {
                        $query->where('code', $nt);
                    });
            });
        }

        $result = $donggoi->get();

        return DataTables::of($result)
            ->addColumn('status', function ($donggoi) {
                return "Đã ép kiện";
            })
            ->addColumn('bale_number', function ($donggoi) {
                return $donggoi->bale->number_of_bales;
            })
            ->addColumn('remain', function ($donggoi) {
                return $donggoi->remaining_bales > 0 ? $donggoi->remaining_bales : $donggoi->bale?->number_of_bales;
            })
            ->addColumn('press_temperature', function ($donggoi) {
                return $donggoi->bale->press_temperature;
            })
            ->addColumn('weight', function ($donggoi) {
                return $donggoi->bale->weight;
            })
            ->addColumn('cut_check', function ($donggoi) {
                return $donggoi->bale->cut_check;
            })
            ->addColumn('evaluation', function ($donggoi) {
                return $donggoi->bale->evaluation;
            })
            ->addColumn('company', function ($donggoi) {
                return $donggoi->rolling
                    ? ($donggoi->curing_house ? $donggoi->curing_house->curing_area->code : "")
                    : ($donggoi->curing_area ? $donggoi->curing_area->code : "");
            })

            ->addColumn('end_time', function ($donggoi) {
                return $donggoi->heated_end ? \Carbon\Carbon::parse($donggoi->heated_end)->format('H:i') : "";
            })

            // ->editColumn('heated_end', function ($donggoi) {
            //     return $donggoi->heated_end ? \Carbon\Carbon::parse($donggoi->heated_end)->format('H:i') : ""; 
            // })

            ->editColumn('date', function ($donggoi) {
                return $donggoi->heated_date ? \Carbon\Carbon::parse($donggoi->heated_date)->format('d-m-Y') : "";
            })
            ->make(true);
    }

    public function getDataDongGoi2(Request $request)
    {
        ini_set('memory_limit', '1020M');
        ini_set('max_execution_time', 300);
        $donggoi = Drum::with(['bale', 'batches', 'rolling'])
            ->whereHas('batches')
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
                'time_to_dry',
                'rolling_code',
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

        // dd($donggoi->get());

        if ($request->has('date') && $request->date) {
            $date = \Carbon\Carbon::createFromFormat('d-m-Y', $request->date)->format('Y-m-d');
            $donggoi->whereDate('heated_date', $date);
        }

        if ($request->has('link') && $request->link) {
            $donggoi->where('link', $request->link);
        }

        if ($request->has('nongtruong') && $request->nongtruong) {

            $nt = $request->nongtruong;

            $donggoi->where(function ($query) use ($nt) {
                $query->whereHas('curing_house.curing_area', function ($query) use ($nt) {
                    $query->where('code', $nt);
                })
                    ->orWhereHas('curing_area', function ($query) use ($nt) {
                        $query->where('code', $nt);
                    });
            });
        }



        // dd($donggoi->rolling);

        $result = $donggoi->get();


        // dd($result);



        return DataTables::of($result)
            ->addColumn('status', function ($donggoi) {
                return "Đã đóng lô";
            })

            ->addColumn('company', function ($donggoi) {
                return $donggoi->rolling
                    ? ($donggoi->curing_house ? $donggoi->curing_house->curing_area->code : "")
                    : ($donggoi->curing_area ? $donggoi->curing_area->code : "");
                // return "";

            })

            ->addColumn('heated_end_time', function ($donggoi) {
                return $donggoi->heated_end ? \Carbon\Carbon::parse($donggoi->heated_end)->format('H:i') : "";
            })

            ->editColumn('date', function ($donggoi) {
                return $donggoi->heated_date ? \Carbon\Carbon::parse($donggoi->heated_date)->format('d-m-Y') : "";
            })
            ->addColumn('batch_codes', function ($donggoi) {
                // dd($donggoi->batches->pluck('batch_code')->toArray());
                return implode(', ', $donggoi->batches->pluck('batch_code')->toArray());
                // return "";
            })
            ->addColumn('bale_counts', function ($donggoi) {
                return implode(', ', $donggoi->batches->map(function ($batch) {
                    return $batch->pivot->bale_count;
                })->toArray());

                // return "";
            })
            ->addColumn('type', function ($donggoi) {
                return $donggoi->curing_house ? 'MDC' : 'MD';
            })
            ->addColumn('press_temperature', function ($donggoi) {
                return $donggoi->bale->press_temperature;
            })
            ->addColumn('weight', function ($donggoi) {
                return $donggoi->bale->weight;
            })
            ->addColumn('cut_check', function ($donggoi) {
                return $donggoi->bale->cut_check;
            })
            ->addColumn('evaluation', function ($donggoi) {
                return $donggoi->bale->evaluation;
            })
            ->make(true);
    }

    public function getList(Request $request)
    {
        // Bắt đầu với Eloquent builder
        ini_set('memory_limit', '512M');

        $list = Batch::with(['drums', 'company', 'warehouse'])
            ->select([
                'id',
                'bale_status',
                'bale_count',
                'expected_grade',
                'link',
                'batch_number',
                'batch_code',
                'checked',
                'exported',
                'sample_cut_number',
                'packaging_type',
                'time',
                'company_id',
                'warehouse_id',
                'from_farm',
                'date',
            ]);


        if ($request->hasAny(['day', 'month', 'year'])) {
            if ($request->filled('year')) {
                $list->whereYear('date', $request->year);
            }
            if ($request->filled('month')) {
                $list->whereMonth('date', $request->month);
            }
            if ($request->filled('day')) {
                $list->whereDay('date', $request->day);
            }
        }


        // dd($request->day, $list->whereDay('date', 1)->get());

        // Lọc theo link
        if ($request->filled('link')) {
            $list->where('link', $request->link);
        }


        if ($request->filled('nongtruong')) {
            $list->where('from_farm', $request->nongtruong);
        }

        $result = $list->get();

        return DataTables::of($result)
            ->editColumn('date', function ($item) {
                return $item->drums && $item->drums->isNotEmpty()
                    ? \Carbon\Carbon::parse($item->drums->last()->heated_date)->format('d-m-Y')
                    : "";
            })
            ->editColumn('time', function ($item) {
                return $item->drums && $item->drums->isNotEmpty()
                    ? \Carbon\Carbon::parse($item->drums->last()->heated_end)->format('H:i')
                    : "";
            })
            ->addColumn('heated_end', function ($item) {
                return $item->drums && $item->drums->isNotEmpty()
                    ? $item->drums->last()->heated_end
                    : "";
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
        // Lấy danh sách drum id, loại trùng
        $requestedIds = explode(',', $request->drums[0] ?? '');
        $ids = array_values(array_filter(array_unique($requestedIds)));

        $farm_codes = [
            "NLNT1" => 'A',
            "NLNT2" => 'B',
            "NLNT3" => 'C',
            "NLNT6" => 'D',
            "NLNT4" => 'E',
            "NLNT5" => 'F',
            "NLNT7" => 'G',
            "NLNT8" => 'H',
            "NLTM"  => 'I',
            "NLTNSR" => 'J',
            "MDBH" => 'EH',
            "MDCR"  => 'AD',
            "NLTMMD" => 'II',
        ];

        $types = [
            "NLNT1" => 'Mủ đông chén',
            "NLNT2" => 'Mủ đông chén',
            "NLNT3" => 'Mủ đông chén',
            "NLNT6" => 'Mủ đông chén',
            "NLNT4" => 'Mủ đông chén',
            "NLNT5" => 'Mủ đông chén',
            "NLNT7" => 'Mủ đông chén',
            "NLNT8" => 'Mủ đông chén',
            "NLTM"  => 'Mủ đông chén',
            "NLTNSR" => 'Mủ đông chén',
            "MDBH" => 'Mủ dây',
            "MDCR"  => 'Mủ dây',
            "NLTMMD" => 'Mủ dây',
        ];

        $companies = [
            "NLNT1" => 2,
            "NLNT2" => 2,
            "NLNT3" => 2,
            "NLNT6" => 2,
            "NLNT4" => 1,
            "NLNT5" => 1,
            "NLNT7" => 1,
            "NLNT8" => 1,
            "NLTM"  => 2,
            "NLTNSR" => 8,
            "MDBH"  => 1,
            "MDCR"  => 2,
            "NLTMMD" => 2,
        ];

        DB::transaction(function () use ($ids, $farm_codes, $types, $companies, $request) {

            foreach ($ids as $id) {
                /** @var \App\Models\Drum $drum */
                $drum = Drum::with(['curing_house.curing_area', 'curing_area', 'bale'])
                    ->findOrFail($id);

                $dt    = Carbon::parse($drum->heated_date);
                $date  = $dt->toDateString(); // YYYY-MM-DD
                $month = (int) $dt->month;

                // Tháng-năm theo khoảng ngày (đúng tuyệt đối)
                $start = $dt->copy()->startOfMonth()->toDateString();                       // YYYY-MM-01
                $next  = $dt->copy()->addMonthNoOverflow()->startOfMonth()->toDateString(); // YYYY-(MM+1)-01

                // Nông trường/khu
                $nongtruong = $drum->curing_house
                    ? $drum->curing_house->curing_area->code
                    : $drum->curing_area->code;

                $farm_code  = $farm_codes[$nongtruong] ?? null;
                $type       = $types[$nongtruong]      ?? null;
                $company_id = $companies[$nongtruong]  ?? null;

                if (!$farm_code) {
                    // Không map được farm_code thì bỏ qua drum này
                    continue;
                }

                $remaining = (int) ($drum->bale->number_of_bales ?? 0);
                if ($remaining <= 0) {
                    continue;
                }

                // 1) Fill lô dở dang (bale_count < 144) trong ĐÚNG tháng-năm
                $openBatch = Batch::where('from_farm', $nongtruong)
                    ->where('link', $drum->link)
                    ->where('date', '>=', $start)
                    ->where('date', '<',  $next)
                    ->where('bale_count', '<', 144)
                    ->orderByDesc('batch_number')      // đúng logic hơn id
                    ->lockForUpdate()
                    ->first();

                if ($openBatch) {
                    $need = 144 - $openBatch->bale_count;
                    $take = min($remaining, $need);

                    $openBatch->bale_count  += $take;
                    if ($openBatch->bale_count == 144) {
                        $openBatch->bale_status = 1;
                    }
                    $openBatch->date = $date; // cập nhật ngày theo heated_date hiện tại
                    $openBatch->save();

                    $openBatch->drums()->attach($drum->id, ['bale_count' => $take]);
                    $remaining -= $take;
                }

                // 2) Nếu còn kiện, tạo lô mới theo MAX(batch_number)+1 trong ĐÚNG tháng-năm
                $lastNumber = (int) (Batch::where('from_farm', $nongtruong)
                    ->where('link', $drum->link)
                    ->where('date', '>=', $start)
                    ->where('date', '<',  $next)
                    ->max('batch_number') ?? 0);

                while ($remaining > 0) {
                    $nextNumber = $lastNumber + 1;
                    $take       = min($remaining, 144);

                    $newBatch = new Batch();
                    $newBatch->batch_code        = $dt->format('y')
                        . $farm_code
                        . $drum->link
                        . $dt->format('m')
                        . str_pad($nextNumber, 2, '0', STR_PAD_LEFT);

                    $newBatch->expected_grade    = $request->expected_grade;
                    $newBatch->sample_cut_number = $request->sample_cut_number;
                    $newBatch->packaging_type    = $request->packaging_type;
                    $newBatch->from_farm         = $nongtruong;
                    $newBatch->type              = $type;
                    $newBatch->batch_month       = $month;            // giữ để hiển thị/tra cứu
                    $newBatch->batch_number      = $nextNumber;       // số lô theo MAX+1
                    $newBatch->time              = $request->time;
                    $newBatch->link              = $drum->link;
                    $newBatch->company_id        = $company_id;
                    $newBatch->bale_count        = $take;
                    $newBatch->bale_status       = ($take == 144) ? 1 : 0;
                    $newBatch->date              = $date;             // BẮT BUỘC set

                    $newBatch->save();
                    $newBatch->drums()->attach($drum->id, ['bale_count' => $take]);

                    $remaining  -= $take;
                    $lastNumber  = $nextNumber; // tăng tiếp cho vòng sau
                }
            }
        });

        return back()->with('success', 'Tạo thành công');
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
    public function edit(string $id) {}

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id) {}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $batch = Batch::findOrFail($id);

        if ($batch) {
            foreach ($batch->drums as $drum) {
                $drum->remaining_bales = 0;
                $drum->save();
            }
            $batch->delete();
        }
        return redirect()->back()->with('delete_success', 'Xóa thành công');
    }

    public function delete_items(Request $request)
    {
        $items = explode(',', $request->drums);

        foreach ($items as $item) {
            $batch = Batch::findOrFail($item);

            foreach ($batch->drums as $drum) {
                $drum->remaining_bales = 0;
                $drum->save();
            }

            $batch->delete();
        }

        return redirect()->back()->with('delete_success', 'Xóa thành công');
    }


    public function viewFindBatch()
    {
        $user = auth::user();
        // dd($user->customer->contracts);
        return view('admin.batch.find', compact('user'));
    }


    public function findBatchWeb(Request $request)
    {
        $batchCode = $request->input('batch_code');

        $batch = Batch::where('batch_code', $batchCode)->first();



        if ($batch) {

            if (Auth::user()->block == 1) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Bạn không có quyền xem lô này. ',
                ], 403);
            }

            $response = [
                'nhamay' => 'NHÀ MÁY CHẾ BIẾN MỦ STOUNG',
                'congty' => 'Đang cập nhật',
                'ma_lo' => $batch->batch_code,
                'khoiluongbanh' => "35kg",
                'khoiluonglohang' => 'Đang cập nhật',
                'ngaycanvat' => 'Đang cập nhật',
                'nongtruong' => 'Đang cập nhật',
                'ngaytiepnhanmu' => 'Đang cập nhật',
                'web_map' => '',
                'loaimu' => 'Đang cập nhật',
                'tong_so_chuyen' => 'Đang cập nhật',
            ];


            if (count($batch->drums) > 0) {

                $drum = $batch->drums->first();
                $farm = optional($drum->rolling->area->farm);
                $area = optional($drum->rolling->area);

                $type = ($area && !in_array($area->code, ['MDCR', 'MDBH', 'NLTMMD'])) ? "Rubber cup lump" : "Rubber tree lace";

                if ($farm) {

                    $web_maps = [
                        1 => "https://experience.arcgis.com/experience/c7fd133ed2e040c7a1a4da2d87ff97cc",
                        2 => "https://experience.arcgis.com/experience/eb50e5662a3f48cfa87f084d46cd4c58",
                        3 => "https://experience.arcgis.com/experience/d9f79e22f99f4c6b8cb6fec7517ca266",
                        4 => "https://experience.arcgis.com/experience/38db7edf94864a1492c462a77cdaf2cd",
                        5 => "https://experience.arcgis.com/experience/288fad0b651641a8a4700c4a10d5673b",
                        6 => "https://experience.arcgis.com/experience/cd1da90d93594777b4047f06f0378f91",
                        7 => "https://experience.arcgis.com/experience/5091e52aaf154025afa43ec994c465f2",
                        8 => "https://experience.arcgis.com/experience/3600c167fe8f429caf6b7d625f57abbf",
                    ];

                    $response['ngaysansxuat'] = Carbon::parse($batch->date)->format('Y-m-d') ?? 'Đang cập nhật';
                    $response['khoiluonglohang'] = $batch->bale_count * 35 / 1000 . "(tons/tấn)";
                    $response['nongtruong'] = $farm->name ?? 'Đang cập nhật';
                    $response['web_map'] = $web_maps[$farm->id] ?? '';
                    $response['congty'] = optional($batch->company)->name ?? 'Đang cập nhật';
                    $response['ngaytiepnhanmu'] = $drum->rolling ? Carbon::parse(optional($drum->rolling)->date_curing)->format('Y-m-d') : "Đang cập nhật";
                    $response['loaimu'] = $type;
                    $response['ngaycanvat'] = $drum->rolling ? Carbon::parse(optional($drum->rolling)->date)->format('Y-m-d') : "Đang cập nhật";


                    $rubbers = $batch->drums[0]?->rolling?->rubbers()->orderBy('package_code', 'asc')->get();

                    $trucksArray = [];
                    $truckCounts = [];


                    $columns = Schema::getColumnListing('plots');


                    $nsColumns = collect($columns)->filter(function ($column) {
                        return Str::startsWith($column, 'ns');
                    })->toArray();

                    foreach ($rubbers as $index => $rubber) {

                        $plots = $rubber->plots->map(function ($plot) use ($nsColumns) {

                            $nsData = $plot->only($nsColumns);

                            $web_maps = [
                                1 => "https://experience.arcgis.com/experience/c7fd133ed2e040c7a1a4da2d87ff97cc",
                                2 => "https://experience.arcgis.com/experience/eb50e5662a3f48cfa87f084d46cd4c58",
                                3 => "https://experience.arcgis.com/experience/d9f79e22f99f4c6b8cb6fec7517ca266",
                                4 => "https://experience.arcgis.com/experience/38db7edf94864a1492c462a77cdaf2cd",
                                5 => "https://experience.arcgis.com/experience/288fad0b651641a8a4700c4a10d5673b",
                                6 => "https://experience.arcgis.com/experience/cd1da90d93594777b4047f06f0378f91",
                                7 => "https://experience.arcgis.com/experience/5091e52aaf154025afa43ec994c465f2",
                                8 => "https://experience.arcgis.com/experience/3600c167fe8f429caf6b7d625f57abbf",
                            ];

                            return array_merge([
                                'lo_vung_trong' => $plot->tenlo,
                                'id_lo' => $plot->id_lo,
                                'du_an' => $plot->duAn,
                                'to' => $plot->to_nt,
                                'lat_cao' => $plot->lat_cao,
                                'nam_trong' => $plot->namtrong,
                                'nam_cao' => $plot->namcao,
                                'tuoi_cao' => $plot->tuoicao,
                                'giong_cay' => $plot->giong,
                                'tong_cay_cao' => $plot->tongcaycao,
                                'mat_do_cay_cao' => $plot->matdocaycao,
                                'tong_kmc' => $plot->tong_kmc,
                                'hangdat' => $plot->hangdat,
                                'dientich' => $plot->dientich,
                                'ns' => $nsData,
                                'web_map' => $web_maps[$plot->farm->id],
                                'toa_do' => [
                                    'x' => $plot->x,
                                    'y' => $plot->y,
                                    'geojson' => json_decode($plot->geojson)
                                ]
                            ]);
                        })->toArray();

                        $truckName = $rubber->truck_name;

                        if (!isset($truckCounts[$truckName])) {
                            $truckCounts[$truckName] = 0;
                        }
                        $truckCounts[$truckName]++;

                        $trucksArray[] = [
                            'truck_name' => $truckName,
                            'thoi_gian_vao' => $rubber->time_di ? Carbon::createFromFormat('d-m-Y H:i', $rubber->time_di)->format('Y-m-d H:i') : null,
                            'thoi_gian_ra' => $rubber->time_ve ? Carbon::createFromFormat('d-m-Y H:i', $rubber->time_ve)->format('Y-m-d H:i') : null,
                            'so_chuyen' => $truckCounts[$truckName],
                            'latex_receive_date' => $rubber->time_ve ? Carbon::createFromFormat('d-m-Y H:i', $rubber->time_ve)->format('Y-m-d') : null,
                            'ngay_cao' => null,
                            'vung_trong' => $plots,
                        ];
                    }

                    $trucksCollection = collect($trucksArray);
                    $response['trucksArray'] = $trucksArray;
                    $response['tong_so_chuyen'] = $trucksCollection->count();
                }
            }
            $response_test = null;

            try {
                $token = "30dd7d4f-bbd4-4c23-b7df-13e5a9e1055f";

                $response_test = Http::withoutVerifying()->withHeaders([
                    'Authorization' => "Bearer {$token}",
                    'Content-Type' => 'application/json',
                ])->get("https://kcs.vrg-crck.com/api/show-factory-code?factoryCode={$batchCode}");

                if ($response_test->successful()) {
                    $data = $response_test->json();
                    $response['results_test'] = $data['results'] ?? null;
                } else {
                    $response['results_test'] = null;
                }
            } catch (\Exception $e) {

                // Log::error("API call failed: " . $e->getMessage());


                $response['results_test'] = null;
            }
        } else {
            return response()->json([
                'status' => 'error',
                'message' => 'Không tìm thấy lô với mã cung cấp.',
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $response
        ]);
    }



    public function proxyApiTest(Request $request)
    {
        $batchCode = $request->input('code');
        $token = "30dd7d4f-bbd4-4c23-b7df-13e5a9e1055f";

        $response = Http::withHeaders([
            'Authorization' => "Bearer {$token}",
            'Content-Type' => 'application/json',
        ])->get("https://kcs.vrg-crck.com/api/show-factory-code?factoryCode={$batchCode}");


        $data = $response->json();


        $result = [
            'date_request' => $data['results']['date_request'] ?? "Đang cập nhật",
            'date_test_end' => $data['results']['testing_result_svr']['date_test_end'] ?? "Đang cập nhật",
            'rank' => $data['results']['testing_result_svr']['rank'] ?? "Đang cập nhật",
            'status' => isset($data['results']['status'])
                ? ($data['results']['status'] == 1 ? "Đạt" : ($data['results']['status'] == 0 ? "Không đạt" : "Chưa kiểm nghiệm"))
                : "Đang cập nhật",

            'avg_dirt' => isset($data['results']['testing_result_svr']['avg_dirt'])
                ? $data['results']['testing_result_svr']['avg_dirt']
                : "",

            'avg_ash' => isset($data['results']['testing_result_svr']['avg_ash'])
                ? $data['results']['testing_result_svr']['avg_ash']
                : "",

            'avg_volatile' => isset($data['results']['testing_result_svr']['avg_volatile'])
                ? $data['results']['testing_result_svr']['avg_volatile']
                : "",

            'avg_nitro' => isset($data['results']['testing_result_svr']['avg_nitro'])
                ? $data['results']['testing_result_svr']['avg_nitro']
                : "",

            'avg_po' => isset($data['results']['testing_result_svr']['avg_po'])
                ? $data['results']['testing_result_svr']['avg_po']
                : "",

            'avg_pri' => isset($data['results']['testing_result_svr']['avg_pri'])
                ? $data['results']['testing_result_svr']['avg_pri']
                : "",

            'avg_viscosity' => isset($data['results']['testing_result_svr']['avg_viscosity'])
                ? $data['results']['testing_result_svr']['avg_viscosity']
                : "",
        ];



        return response()->json($result, $response->status());
    }

    public function updateLots(Request $request)
    {
        $query = Batch::where('from_farm', $request->source)
            ->when($request->month, fn($q) => $q->whereMonth('date', $request->month))
            ->when($request->year, fn($q) => $q->whereYear('date', $request->year))
            ->where('link', $request->link);

        $query->update(['checked' => 0]);

        $total = $query->count();

        return response()->json([
            'status' => 'ok',
            'total' => $total,
            'message' => 'Đã khởi tạo danh sách cần cập nhật'
        ]);
    }

    public function updateLotsStep(Request $request)
    {
        $limit = 5;
        $offset = $request->offset ?? 0;
        $token = "30dd7d4f-bbd4-4c23-b7df-13e5a9e1055f";

        $batches = Batch::where('from_farm', $request->source)
            ->when($request->month, fn($q) => $q->whereMonth('date', $request->month))
            ->when($request->year, fn($q) => $q->whereYear('date', $request->year))
            ->where('link', $request->link)
            ->orderBy('id')
            ->skip($offset)
            ->take($limit)
            ->get();

        if ($batches->isEmpty()) {
            return response()->json(['done' => true, 'message' => 'Hoàn tất cập nhật tất cả lô!']);
        }

        // Pool API requests song song
        $results = Http::pool(function ($pool) use ($batches, $token) {
            foreach ($batches as $item) {
                $pool->withoutVerifying()
                    ->withHeaders([
                        'Authorization' => "Bearer {$token}",
                        'Accept' => 'application/json',
                    ])
                    ->get("https://kcs.vrg-crck.com/api/show-factory-code", [
                        'factoryCode' => $item->batch_code,
                    ]);
            }
        });

        foreach ($results as $i => $response) {
            $item = $batches[$i];

            if ($response->successful()) {
                $data = $response->json();

                if (isset($data['results']['status']) && $data['results']['status'] == 1) {
                    $item->checked = 1;

                    if (isset($data['results']['testing_result_svr'])) {
                        $rank = $data['results']['testing_result_svr']['rank'] ?? null;
                        $item->expected_grade = $rank === '10_VRG' ? 'CSR10' : 'CSR20';
                    } else {
                        // 🟢 Nếu không có rank, giữ nguyên giá trị cũ (tránh null)
                        $item->expected_grade = $item->expected_grade ?? 'CSR20';
                    }

                    $item->save();
                }
            }
        }

        return response()->json([
            'done' => false,
            'next' => $offset + $limit,
            'message' => "Đã xử lý từ {$offset} đến " . ($offset + $limit),
        ]);
    }

    public function finalizeChecked(Request $request)
    {
        $query = Batch::where('from_farm', $request->source)
            ->when($request->month, fn($q) => $q->whereMonth('date', $request->month))
            ->when($request->year, fn($q) => $q->whereYear('date', $request->year))
            ->where('link', $request->link);

        $allBatches = $query->get();
        $batches_notChecked = $allBatches->where('checked', 0)->sortBy('id');
        $indexedBatches = $allBatches->keyBy('batch_number');

        foreach ($batches_notChecked as $batch) {
            $previous = $batch->batch_number !== 1 ? ($indexedBatches[$batch->batch_number - 1] ?? null) : null;
            $next = $indexedBatches[$batch->batch_number + 1] ?? null;

            // Nếu cả 2 bên đều checked
            if ($previous && $next && $previous->checked && $next->checked) {
                $batch->checked = 1;
                if (!$batch->expected_grade) {
                    $batch->expected_grade = $previous->expected_grade ?? $next->expected_grade;
                }
                $batch->save();
                continue;
            }

            // Nếu là lô đầu tiên và có lô sau checked
            if ($batch->batch_number == 1 && $next && $next->checked) {
                $batch->checked = 1;
                if (!$batch->expected_grade) {
                    $batch->expected_grade = $next->expected_grade;
                }
                $batch->save();
                continue;
            }

            // Nếu là lô cuối cùng và có lô trước checked
            if ($next === null && $previous && $previous->checked) {
                $batch->checked = 1;
                if (!$batch->expected_grade) {
                    $batch->expected_grade = $previous->expected_grade;
                }
                $batch->save();
                continue;
            }

            if ($previous && $previous->checked) {
                $batch->checked = 1;
                if (!$batch->expected_grade) {
                    $batch->expected_grade = $previous->expected_grade;
                }
                $batch->save();
            }
        }

        return response()->json(['message' => 'Đã cập nhật lô kế cận']);
    }

    public function updateLotsOLD(Request $request)
    {
        ini_set('max_execution_time', 500);
        $token = "30dd7d4f-bbd4-4c23-b7df-13e5a9e1055f";

        $query = Batch::where('from_farm', $request->source)
            ->when($request->month, function ($query) use ($request) {
                $query->whereMonth('date', $request->month);
            })
            ->when($request->year, function ($query) use ($request) {
                $query->whereYear('date', $request->year);
            })
            ->where('link', $request->link);

        $query->update(['checked' => 0]);

        $allBatches = $query->get();

        $batchSize = 20;
        $chunkedBatches = $allBatches->chunk($batchSize);

        $responses = [];

        foreach ($chunkedBatches as $chunk) {
            $results = Http::pool(function ($pool) use ($chunk, $token) {
                foreach ($chunk as $item) {
                    $pool->withoutVerifying()
                        ->withHeaders([
                            'Authorization' => "Bearer {$token}",
                            'Accept' => 'application/json',
                            'Connection' => 'keep-alive',
                        ])->get("https://kcs.vrg-crck.com/api/show-factory-code", [
                            'factoryCode' => $item->batch_code,
                        ]);
                }
            });

            $items = $chunk->values();

            foreach ($results as $index => $response) {
                $item = $items[$index];

                if ($response->successful()) {
                    $data = $response->json();
                    if (isset($data['results']['status']) && $data['results']['status'] == 1) {
                        $item->checked = 1;
                        if (isset($data['results']['testing_result_svr'])) {
                            $item->expected_grade = $data['results']['testing_result_svr']['rank'] == '10_VRG' ? 'CSR10' : 'CSR20';
                        }
                        $item->save();
                    }
                    $responses[] = $data;
                } else {
                    $responses[] = [
                        'error' => $response->status(),
                        'message' => 'Failed to fetch data for batch: ' . $item->batch_code,
                    ];
                }
            }
        }

        // Các lô chưa được kiểm tra
        $batches_notChecked = $allBatches->where('checked', 0)->sortBy('id');
        $indexedBatches = $allBatches->keyBy('batch_number');

        foreach ($batches_notChecked as $batch) {
            $previous = $batch->batch_number !== 1 ? ($indexedBatches[$batch->batch_number - 1] ?? null) : null;
            $next = $indexedBatches[$batch->batch_number + 1] ?? null;

            // Điều kiện để cập nhật lô lẻ nếu lô trước và sau đã được kiểm tra
            if ($previous !== null && $next !== null && $previous->checked == 1 && $next->checked == 1) {
                $batch->checked = 1;
                $batch->save();
                continue;
            }

            // Cập nhật lô đầu tiên nếu có lô tiếp theo đã được kiểm tra
            if ($batch->batch_number == 1 && $next !== null && $next->checked == 1) {
                $batch->checked = 1;
                $batch->save();
                continue;
            }

            // Cập nhật lô cuối nếu có lô trước đó đã được kiểm tra
            if ($next === null && $previous !== null && $previous->checked == 1) {
                $batch->checked = 1;
                $batch->save();
                continue;
            }

            // Cập nhật bất kỳ lô lẻ nào khác nếu có điều kiện cần thiết
            if ($previous !== null && $previous->checked == 1) {
                $batch->checked = 1;
                $batch->save();
            }
        }


        return redirect()->back()->with('delete_success', 'Cập nhật thành công');
    }

    public function back_to_heat(Request $request)
    {

        $drums = explode(',', $request->drums_to_back);

        foreach ($drums as $drum) {
            $item = Drum::findOrFail($drum);

            if ($item) {
                $item->status = 1;
                $item->baled = null;
                $item->giao_ca = null;
                $item->bale->delete();
                $item->save();
            }
        }

        return redirect()->back()->with('success' . "Chuyển thành công!");
    }
}

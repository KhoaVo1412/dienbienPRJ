<?php

namespace App\Http\Controllers;

use App\Models\Batch;
use Illuminate\Http\Request;
use App\Models\CuringHouse;
use App\Models\Rolling;
use App\Models\Drum;
use App\Models\DrumPerDay;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Models\ResetTime;
use App\Models\Shipment;
use Illuminate\Support\Facades\Gate;
use App\Models\Company;

use App\Models\CuringArea;
use App\Models\Rubber;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function indexfactory(Request $request)
    {
        $rollings = Rolling::all();
        $houses = CuringHouse::all();
        $reset = ResetTime::first();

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

        $currentTime = Carbon::now();
        $today = Carbon::today();
        $yesterday = Carbon::yesterday();


        if ($currentTime->hour < 6) {
            $date = $yesterday->format('d/m/Y');
            $date_total = $yesterday->format('Y/m/d');
        } else {
            $date = $today->format('d/m/Y');
            $date_total = $today->format('Y/m/d');
        }

        $orders = Shipment::where('status', 0)->count();

        $totalBatches = Batch::whereMonth('date', now()->format('m'))->get()->count();


        $drums = Drum::where('date', $date_total)->get()->count();

        $total_bhck = 0;
        $total_crck2 = 0;

        Company::where('code', 'B.H.C.K')->first()->farms->map(function ($farm) use (&$total_bhck) {
            $farm->curing_areas->map(function ($area) use (&$total_bhck) {
                $total_bhck += $area->containing;
            });
        });

        Company::where('code', 'C.R.C.K.2')->first()->farms->map(function ($farm) use (&$total_crck2) {
            $farm->curing_areas->map(function ($area) use (&$total_crck2) {
                $total_crck2 += $area->containing;
            });
        });


        //Tháng năm hiện tại
        $month = $request->input('month', now()->month);
        $year = $request->input('year', now()->year);

        $rubberDataMdc = Rubber::selectRaw('farm_id, SUM(dry_weight) as total_dry_weight_mdc')
            ->groupBy('farm_id')
            ->where('input_status', 1)
            ->where('latex_type', '!=', 'Rubber tree lace')
            ->when($month, function ($query) use ($month) {
                return $query->whereMonth('date', $month);
            })
            ->when($year, function ($query) use ($year) {
                return $query->whereYear('date', $year);
            })
            ->with('farm')
            ->get();
        $farmNameMdc = $rubberDataMdc->map(fn($item) => $item->farm->name)->toArray();
        $dryWeightMdc = $rubberDataMdc->pluck('total_dry_weight_mdc')->toArray();

        $rubberData = Rubber::selectRaw('farm_id, SUM(dry_weight) as total_dry_weight')
            ->groupBy('farm_id')
            ->where('input_status', 1)
            ->where('latex_type', '=', 'Rubber tree lace')
            ->when($month, function ($query) use ($month) {
                return $query->whereMonth('date', $month);
            })
            ->when($year, function ($query) use ($year) {
                return $query->whereYear('date', $year);
            })
            ->with('farm')
            ->get();
        $farmNames = $rubberData->map(fn($item) => $item->farm->name)->toArray();
        $dryWeights = $rubberData->pluck('total_dry_weight')->toArray();
        // data sum rubber->
        // $mdcrWeight = $rubberData->whereIn('farm_id', [1, 2, 3, 4])->sum('total_dry_weight');
        // $mdbhWeight = $rubberData->whereIn('farm_id', [5, 6, 7, 8])->sum('total_dry_weight');
        // $tmmdWeight = $rubberData->whereIn('farm_id', [9])->sum('total_dry_weight');

        // Thêm tên và giá trị vao bieu do
        // $farmNames = array_merge($farmNames, ['MDCR', 'MDBH', 'TMMD']);
        // $dryWeights = array_merge($dryWeights, [$mdcrWeight, $mdbhWeight, $tmmdWeight]);

        //Tổng mủ công ty thu mua
        $monthCpn = $request->input('monthCpn', now()->month);
        $yearCpn = $request->input('yearCpn', now()->year);
        $rubberDataCpn = Rubber::selectRaw('farm_id, SUM(dry_weight) as total_dry_weight_company')
            ->groupBy('farm_id')
            ->where('input_status', 1)
            ->when($monthCpn, function ($query) use ($monthCpn) {
                return $query->whereMonth('date', $monthCpn);
            })
            ->when($yearCpn, function ($query) use ($yearCpn) {
                return $query->whereYear('date', $yearCpn);
            })
            ->with('farm')
            ->get();

        $BhckWeightCpn = $rubberDataCpn->whereIn('farm_id', [4, 5, 7, 8])->sum('total_dry_weight_company');
        $Crck2WeightCpn = $rubberDataCpn->whereIn('farm_id', [1, 2, 3, 6])->sum('total_dry_weight_company');
        $TmWeightCpn = $rubberDataCpn->whereIn('farm_id', [9])->sum('total_dry_weight_company');
        $TnsrWeightCpn = $rubberDataCpn->whereIn('farm_id', [10])->sum('total_dry_weight_company');

        $farmNamesCpn = ['BHCK', 'CRCK2', 'TM', 'TNSR'];
        $dryWeightsCpn =  [$BhckWeightCpn, $Crck2WeightCpn, $TmWeightCpn, $TnsrWeightCpn];

        if ($request->ajax()) {
            return response()->json([
                'farmNameMdc' => $farmNameMdc,
                'dryWeights' => $dryWeights,

                'farmNames' => $farmNames,
                'dryWeightMdc' => $dryWeightMdc,

                'farmNamesCpn' => $farmNamesCpn,
                'dryWeightsCpn' => $dryWeightsCpn,
            ]);
        }
        return view('admin.home', compact('monthCpn', 'yearCpn', 'month', 'year', 'farmNamesCpn', 'dryWeightsCpn', 'farmNames', 'dryWeights', 'farmNameMdc', 'dryWeightMdc', 'drums_per_day_3tan', 'drums_per_day_6tan', 'date', 'drums', 'orders', 'totalBatches', 'total_bhck', 'total_crck2'));
    }
    public function index(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Admin → luôn hiển thị trang chọn module
        if ($user->hasRole('Admin')) {
            return view('admin.homemodules');
        }

        // Roles thuộc nhà máy (sync từ bảng roless)
        $factoryRoles = [
            'Admin NM', 'Nguyên liệu', 'Cán vắt',
            'Kho BHCK', 'Kho CRCK2', 'Hợp Đồng BHCK', 'Hợp Đồng CRCK2',
            'Ca trưởng 3T', 'Ca trưởng 6T', 'DRC', 'customer',
        ];

        // Roles thuộc vườn cây (không bao gồm Admin)
        $gardenRoles = [
            'Công Nhân', 'Tổ Trưởng', 'Quản Lý Kho',
            'Quản Lý', 'Cấu Hình Trang Chủ', 'Cấu Hình Đăng Nhập',
            'Cấu Hình Map', 'Quản Lý Tài Khoản',
        ];

        $hasFactory = $user->hasAnyRole($factoryRoles);
        $hasGarden  = $user->hasAnyRole($gardenRoles);

        // Chỉ có quyền vườn cây → vào thẳng, không qua trang chọn
        if ($hasGarden && !$hasFactory) {
            return redirect()->route('admin.dashboardVc');
        }

        // Chỉ có quyền nhà máy → vào thẳng, không qua trang chọn
        if ($hasFactory && !$hasGarden) {
            return redirect()->route('home.factory');
        }

        // Có cả 2 quyền → hiển thị trang chọn module
        return view('admin.homemodules');
    }
    public function filterBatches(Request $request)
    {
        $company = $request->input('company');
        $monthB = $request->input('monthB');

        $batches = Batch::selectRaw('
            batches.from_farm,
            companies.code as company_name,
            MONTH(batches.date) as monthB,
            COUNT(DISTINCT batches.id) as total_balecount,
            COALESCE(SUM(DISTINCT r.dry_weight), 0) as total_raw_weight
        ')
            ->join('companies', 'batches.company_id', '=', 'companies.id')
            ->leftJoinSub(
                DB::table('rubber')
                    ->selectRaw('
                        CASE 
                            WHEN rubber.receiving_place_id IN (11, 21) THEN rubber.receiving_place_id
                            ELSE rubber.farm_id
                        END AS farm_receiving_id,
                        MONTH(rubber.date) as monthB,
                        SUM(DISTINCT rubber.dry_weight) as dry_weight
                    ')
                    ->where('rubber.input_status', 1)
                    ->groupBy('farm_receiving_id', 'monthB'),
                'r',
                function ($join) {
                    $join->on('r.farm_receiving_id', '=', DB::raw("
                        CASE 
                            WHEN batches.from_farm = 'NLNT1' THEN 1
                            WHEN batches.from_farm = 'NLNT2' THEN 2
                            WHEN batches.from_farm = 'NLNT3' THEN 3
                            WHEN batches.from_farm = 'NLNT4' THEN 4
                            WHEN batches.from_farm = 'NLNT5' THEN 5
                            WHEN batches.from_farm = 'NLNT6' THEN 6
                            WHEN batches.from_farm = 'NLNT7' THEN 7
                            WHEN batches.from_farm = 'NLNT8' THEN 8
                            WHEN batches.from_farm = 'NLTM' THEN 9
                            WHEN batches.from_farm = 'NLTNSR' THEN 10
                            WHEN batches.from_farm = 'MDCR' THEN 11
                            WHEN batches.from_farm = 'NLTMMD' THEN 21
                            ELSE NULL
                        END
                    "))
                        ->on(DB::raw('MONTH(batches.date)'), '=', 'r.monthB');
                }
            )
            ->when($company, function ($query) use ($company) {
                $query->where('batches.company_id', $company);

                if ($company == 1) {
                    $query->whereIn('batches.from_farm', ['NLNT4', 'NLNT5', 'NLNT7', 'NLNT8', 'NLTM', 'MDCR', 'NLTMMD']);
                } elseif ($company == 2) {
                    $query->whereIn('batches.from_farm', ['NLNT1', 'NLNT2', 'NLNT3', 'NLNT6', 'NLTM', 'MDCR', 'NLTMMD']);
                } elseif ($company == 8) {
                    $query->whereIn('batches.from_farm', ['NLTNSR']);
                }
            })
            ->when($monthB, function ($query) use ($monthB) {
                $query->whereRaw('MONTH(batches.date) = ?', [$monthB]);
            })
            ->groupBy('batches.from_farm', 'companies.code', DB::raw('MONTH(batches.date)'))
            ->orderBy('batches.from_farm')
            ->orderBy('monthB')
            ->get();

        return response()->json(['data' => $batches]);
    }


    // public function filterBatches(Request $request)
    // {
    //     $company = $request->input('company');
    //     $monthB = $request->input('monthB');

    //     $batches = Batch::selectRaw('
    //     batches.from_farm,
    //     companies.code as company_name,
    //     MONTH(batches.date) as monthB,
    //     COUNT(DISTINCT batches.id) as total_balecount,
    //     COALESCE(SUM(DISTINCT rubber.dry_weight), 0) as total_raw_weight
    //     ')->join('companies', 'batches.company_id', '=', 'companies.id')
    //         ->leftJoinSub(
    //             DB::table('rubber')->selectRaw('
    //             CASE
    //                 WHEN rubber.farm_id IS NOT NULL THEN rubber.farm_id
    //                 WHEN rubber.receiving_place_id IS NOT NULL THEN rubber.receiving_place_id
    //                 ELSE NULL
    //             END as place_id,
    //             MONTH(rubber.date) as monthB,
    //             SUM(rubber.dry_weight) as dry_weight
    //         ')->where('rubber.input_status', 1)->groupBy('place_id', 'monthB'),
    //             'rubber',
    //             function ($join) {
    //                 $join->on('rubber.place_id', '=', DB::raw("
    //                 CASE 
    //                     WHEN batches.from_farm = 'NLNT1' THEN 1
    //                     WHEN batches.from_farm = 'NLNT2' THEN 2
    //                     WHEN batches.from_farm = 'NLNT3' THEN 3
    //                     WHEN batches.from_farm = 'NLNT4' THEN 4
    //                     WHEN batches.from_farm = 'NLNT5' THEN 5
    //                     WHEN batches.from_farm = 'NLNT6' THEN 6
    //                     WHEN batches.from_farm = 'NLNT7' THEN 7
    //                     WHEN batches.from_farm = 'NLNT8' THEN 8
    //                     WHEN batches.from_farm = 'NLTM' THEN 9
    //                     WHEN batches.from_farm = 'NLTNSR' THEN 10                       
    //                     ELSE NULL
    //                 END
    //             "))->on(DB::raw('MONTH(batches.date)'), '=', 'rubber.monthB');
    //             }
    //         )
    //         ->when($company, function ($query) use ($company) {
    //             $query->where('batches.company_id', $company);

    //             if ($company == 1) {
    //                 $query->whereIn('batches.from_farm', ['NLNT4', 'NLNT5', 'NLNT7', 'NLNT8', 'NLTM', 'MDCR', 'NLTMMD']);
    //             } elseif ($company == 2) {
    //                 $query->whereIn('batches.from_farm', ['NLNT1', 'NLNT2', 'NLNT3', 'NLNT6', 'NLTM', 'MDCR', 'NLTMMD']);
    //             } elseif ($company == 8) {
    //                 $query->whereIn('batches.from_farm', ['NLTNSR']);
    //             }
    //         })
    //         ->when($monthB, function ($query) use ($monthB) {
    //             $query->whereRaw('MONTH(batches.date) = ?', [$monthB]);
    //         })
    //         ->groupBy('batches.from_farm', 'companies.code', DB::raw('MONTH(batches.date)'))
    //         ->orderBy('batches.from_farm')
    //         ->orderBy('monthB')
    //         ->get();

    //     return response()->json(['data' => $batches]);
    // }

    public function get_data(Request $request)
    {

        $ten_nha_u = CuringArea::all()->pluck('code');

        $khoi_luong = CuringArea::all()->pluck('containing')->map(function ($value) {
            return $value / 1000;
        });


        $allFarmIds = Rubber::distinct()->pluck('farm_id');

        $freshweights_cup = Rubber::select('farm_id', DB::raw('SUM(fresh_weight) as total_freshweight'))
            ->where('date', today())
            ->whereIn('latex_type', ['Rubber cup lump', 'THU MUA MĐC', 'MĐC GIA CÔNG'])
            ->groupBy('farm_id')
            ->pluck('total_freshweight', 'farm_id');

        $freshweights_string = Rubber::select('farm_id', DB::raw('SUM(fresh_weight) as total_freshweight'))
            ->where('date', today())
            ->whereIn('latex_type', ['Rubber tree lace', 'THU MUA MD'])
            ->groupBy('farm_id')
            ->pluck('total_freshweight', 'farm_id');


        $result_cup = $allFarmIds->mapWithKeys(function ($farmId) use ($freshweights_cup) {
            return [$farmId => $freshweights_cup[$farmId] ?? 0];
        });

        $result_string = $allFarmIds->mapWithKeys(function ($farmId) use ($freshweights_string) {
            return [$farmId => $freshweights_string[$farmId] ?? 0];
        });

        $result_cup = $result_cup->toArray();
        $result_string = $result_string->toArray();

        $mapping = [
            1 => "Farm 1",
            2 => "Farm 2",
            3 => "Farm 3",
            4 => "Farm 4",
            5 => "Farm 5",
            6 => "Farm 6",
            7 => "Farm 7",
            8 => "Farm 8",
            9 => "OTHER",
            10 => "TNSR",
        ];


        $result_cup_mapped = [];
        $result_string_mapped = [];


        foreach ($mapping as $farmId => $farmName) {

            $result_cup_mapped[$farmName] = $result_cup[$farmId] ?? 0;


            $result_string_mapped[$farmName] = $result_string[$farmId] ?? 0;
        }

        $data_cup = array_values($result_cup_mapped);
        $data_string = array_values($result_string_mapped);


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


        $pie = [
            isset($drums_per_day_3tan[0]['total_number']) && $drums_per_day_3tan[0]['total_number'] > 0 ? $drums_per_day_3tan[0]['total_number'] : 0,
            isset($drums_per_day_6tan[0]['total_number']) && $drums_per_day_6tan[0]['total_number'] > 0 ? $drums_per_day_6tan[0]['total_number'] : 0
        ];

        return response()->json([
            'nha_u' => $ten_nha_u,
            'khoi_luong' => $khoi_luong,
            'thung' => $pie,
            'fresh_weight_cup' => $result_cup_mapped,
            'fresh_weight_string' => $result_string_mapped,
        ]);
    }
}

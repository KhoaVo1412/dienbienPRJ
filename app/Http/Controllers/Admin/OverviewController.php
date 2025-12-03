<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Drum;
use App\Models\Bale;
use App\Models\Batch;
use App\Models\CuringArea;
use App\Models\CuringHouse;
use App\Models\Rolling;
use App\Services\BaleDataService;
use App\Services\BatchDataService;
use App\Services\HeatDataService;
use App\Services\MachineDataService;
use Illuminate\Support\Facades\Gate;
use Yajra\DataTables\Facades\DataTables;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class OverviewController extends Controller
{
    protected $machineDataService;
    protected $heatDataService;
    protected $batchDataService;
    protected $baleDataService;

    public function __construct(
        MachineDataService $machineDataService,
        HeatDataService $heatDataService,
        BatchDataService $batchDataService,
        BaleDataService $baleDataService
    ) {
        $this->machineDataService = $machineDataService;
        $this->heatDataService = $heatDataService;
        $this->batchDataService = $batchDataService;
        $this->baleDataService = $baleDataService;
    }
    public function showProcessingInfo1(Request $request)
    {
        $machineData = $this->machineDataService->getIndexData();
        $heatData = $this->heatDataService->getIndexData();
        $batchData = $this->batchDataService->getIndexData();
        $baleData = $this->baleDataService->getIndexData();

        $totals = Rolling::where('status', 0)
            ->select('curing_house_id', DB::raw(
                'SUM(CASE WHEN remaining > 0 THEN remaining ELSE weight_to_roll END) AS total_weight'
            ))
            ->groupBy('curing_house_id')
            ->pluck('total_weight', 'curing_house_id'); // [house_id => total_weight]

        $houses = CuringHouse::orderBy('code')->get()->map(function ($h) use ($totals) {
            $h->containing = (float) ($totals[$h->id] ?? 0);
            return $h;
        });

        $houses_containing = $houses->filter(fn($h) => $h->containing > 0)->values();

        $areas = CuringArea::whereIn('code', ['NLTMMD', 'MDBH', 'MDCR'])
            ->orderBy('code')
            ->get()
            ->map(function ($a) {
                $a->containing = 0.0;
                return $a;
            });

        $combinedAreas = $houses_containing->concat($areas)->values();

        $rollings = Rolling::with(['house:id,code', 'area:id,code'])
            ->where('status', 0)
            ->orderBy('date', 'asc')
            ->get([
                'id',
                'date',
                'remaining',
                'weight_to_roll',
                'curing_house_id',
                'curing_area_id',
                'status',
            ]);

        return view('processing_info', compact(
            'combinedAreas',
            'houses_containing',
            'houses',
            'areas',
            'rollings',
            'machineData',
            'heatData',
            'batchData',
            'baleData'
        ));
    }
    public function data(Request $request)
    {
        $from = $request->input('filter_date_range_from');
        $to   = $request->input('filter_date_range_to');
        $link = $request->input('filter_link');
        $area = $request->input('filter_area');
        if (!$from && !$to) {
            $from = now()->subDays(30)->toDateString();
        }
        $query = Drum::query()
            ->select([
                'id',
                'rolling_code',
                'link',
                'name',
                'date',
                'location',
                'status',
                'supervisor',
                'time',
                'thickness',
                'trang_thai_com',
                'impurity_removing',
                'heated_start',
                'oven',
                'temp',
                'temp2',
                'time_to_dry',
                'heated_end',
                'curing_house_id'
            ])
            ->with([
                'rolling:id,code,date,date_curing',
                'curing_house:id,code',
                'batches' => function ($q) use ($area) {
                    $q->select('batches.id', 'batch_code', 'from_farm');
                    if ($area) $q->where('from_farm', $area);
                },
                'bale:id,drum_id',
            ])
            // lọc theo rolling.date qua whereHas
            ->when($from || $to, function ($q) use ($from, $to) {
                $q->whereHas('rolling', function ($rq) use ($from, $to) {
                    if ($from && $to)        $rq->whereBetween('date', [$from, $to]);
                    elseif ($from && !$to)   $rq->where('date', '>=', $from);
                    else                     $rq->where('date', '<=', $to);
                });
            })
            ->when($link, fn($q) => $q->where('link', $link))
            ->when($area, fn($q) => $q->whereHas('batches', fn($bq) => $bq->where('from_farm', $area)));

        return DataTables::eloquent($query)
            ->addColumn('drum_id', fn(Drum $d) => $d->id)
            ->addColumn('status', function (Drum $d) {
                return match ((int)($d->status ?? -1)) {
                    0 => 'Chờ xử lý nhiệt',
                    1 => 'Đang xử lý nhiệt',
                    2 => 'Giao ca',
                    3 => 'Đổi ca',
                    5 => ($d->bale ? ($d->batches->isNotEmpty() ? 'Đã đóng lô' : 'Đã ép kiện (chưa đóng lô)')
                        : 'Đã xử lý nhiệt (chưa ép kiện)'),
                    default => 'Không xác định',
                };
            })
            ->addColumn(
                'from_farm',
                fn(Drum $d) =>
                $d->batches->pluck('from_farm')->filter()->unique()->values()->implode(', ')
            )
            ->addColumn(
                'curing_house_code',
                function (Drum $d) {
                    $curingCode = $d->curing_house?->code
                        ? str_replace('NLCVNT', 'C', $d->curing_house->code)
                        : '';

                    $locationInfo = $d->location ? ' - ' . $d->location : '';

                    return $curingCode . $locationInfo;
                }
            )
            ->addColumn(
                'date_curing_dmy',
                fn(Drum $d) =>
                $d->rolling?->date_curing?->format('d-m-Y') ?? ''
            )
            ->addColumn(
                'drum_date_dmy',
                fn(Drum $d) =>
                $d->date?->format('d-m-Y') ?? ''
            )
            // gia công nhiệt
            ->addColumn('heated_start_date', fn(Drum $d) => $d->heated_start?->format('d-m-Y') ?? '')
            ->addColumn('heated_start_time', fn(Drum $d) => $d->heated_start?->format('H:i:s') ?? '')
            ->addColumn('heated_end_date',   fn(Drum $d) => $d->heated_end?->format('d-m-Y') ?? '')
            ->addColumn('heated_end_time',   fn(Drum $d) => $d->heated_end?->format('H:i:s') ?? '')
            ->editColumn(
                'impurity_removing',
                fn(Drum $d) =>
                $d->impurity_removing ?? $d->inpurity_removing
            )
            ->addColumn(
                'bale_counts',
                fn(Drum $d) =>
                $d->batches->pluck('pivot.bale_count')->filter()->values()->implode(', ')
            )
            ->addColumn(
                'batch_codes',
                fn(Drum $d) =>
                $d->batches->pluck('batch_code')->filter()->values()->implode(', ')
            )
            // ->orderColumn('rolling_date_dmy', function ($q, $order) {
            //     $drumTable    = (new Drum())->getTable();              // drums
            //     $rollingTable = (new Rolling())->getTable();           // rubber_warehouses
            //     $q->orderBy(
            //         Rolling::select('date')
            //             ->whereColumn("$rollingTable.code", "$drumTable.rolling_code")
            //             ->limit(1),
            //         $order
            //     );
            // })
            ->toJson();
    }

    public function edit(Rolling $rolling)
    {
        $houses = CuringHouse::orderBy('code')->pluck('code', 'id'); // [id => code]
        $areas  = CuringArea::orderBy('name')->pluck('name', 'id');  // [id => name]

        return view('overviews.canvat.edit', compact('rolling', 'houses', 'areas'));
    }

    public function update(Request $request, Rolling $rolling)
    {
        $data = $request->validate([
            // Ngày/giờ
            'date'         => 'nullable|date',       // Ngày gia công (nếu dùng)
            'time'         => 'nullable|string|max:20',
            'date_curing'  => 'nullable|date',       // *** Ngày cán vắt ***
            'timeRoll'     => 'nullable|string|max:20', // nếu lưu kiểu HH:mm, còn nếu phút thì đổi integer

            // Thông tin cán
            'weight_to_roll'     => 'nullable|numeric',
            'impurity_removing'  => 'nullable|string',

            // Liên kết khu/nhà ủ
            'curing_house_id' => 'nullable|integer|exists:curing_houses,id',
            'curing_area_id'  => 'nullable|integer|exists:curing_areas,id',
        ]);

        foreach (['date', 'time', 'date_curing', 'timeRoll', 'weight_to_roll', 'impurity_removing'] as $f) {
            if (array_key_exists($f, $data)) {
                $rolling->{$f} = $data[$f];
            }
        }
        if (array_key_exists('curing_house_id', $data)) {
            $rolling->curing_house_id = $data['curing_house_id'];
        }
        if (array_key_exists('curing_area_id', $data)) {
            $rolling->curing_area_id = $data['curing_area_id'];
        }

        $rolling->save();

        return redirect()
            ->route('rollings.edit', $rolling)
            ->with('status', 'Đã lưu thông tin Cán vắt (Rolling).');
    }
    public function hatEdit(Drum $drum)
    {
        // abort_unless((int) $drum->status === 0, 403, 'Không thể sửa: status ≠ 1');
        return view('overviews.hat.edit', compact('drum'));
    }

    public function hatUpdate(Request $req, Drum $drum)
    {
        $data = $req->validate([
            // chung
            'status'            => 'nullable|integer',
            'code'              => 'nullable|string|max:255',
            'name'              => 'nullable|string|max:255',
            'remaining_bales'   => 'nullable|integer',
            'last_index'        => 'nullable|integer',
            'link'              => 'nullable|integer',
            'supervisor'        => 'nullable|string',
            'curing_house_id'   => 'nullable|integer',
            'curing_area_id'    => 'nullable|integer',
            'rolling_code'      => 'nullable|integer',
            'time_to_dry'      => 'nullable|integer',

            // hạt
            'date'              => 'nullable|date',
            'time'              => 'nullable',
            'thickness'         => 'nullable|string',
            'trang_thai_com'    => 'nullable|string',
            'impurity_removing' => 'nullable|string',
            'validation'        => 'nullable|string',
            'state'             => 'nullable|string',
            'baled'             => 'nullable|integer',
            'bale_id'           => 'nullable|integer',
            'batch_id'          => 'nullable|integer',
        ]);

        foreach ($data as $k => $v) {
            $drum->{$k} = $v;
        }
        $drum->save();

        return back()->with('status', 'Đã lưu thông tin Gia công hạt.');
    }

    public function nhietEdit(Drum $drum)
    {
        return view('overviews.nhiet.edit', compact('drum'));
    }

    public function nhietSave(Request $req, Drum $drum)
    {
        $data = $req->validate([
            'heated_date'       => 'nullable|date',
            'heated_end'        => 'nullable|date',
            'time_to_dry'       => 'nullable',
            'temp'              => 'nullable|integer',
            'temp2'             => 'nullable|integer',
            'oven'              => 'nullable|integer',
            'link'              => 'nullable|integer',
            'heating_supervisor' => 'nullable|string',
            'supervisor'        => 'nullable|string',
            'validation'        => 'nullable|string',
            'state'             => 'nullable|string',
            'status'            => 'nullable|integer',
        ]);

        foreach ($data as $k => $v) {
            $drum->{$k} = $v;
        }
        if (!empty($data['heated_date']) && (int)$drum->status === 0) {
            $drum->status = 1;
        }

        $drum->save();

        return back()->with('status', 'Đã lưu thông tin Gia công nhiệt.');
    }
    public function nhietFinalize(Drum $drum)
    {
        if (empty($drum->heated_date)) {
            return back()->with('error', 'Chưa có thời điểm bắt đầu sấy (heated_date).');
        }
        if (empty($drum->heated_end)) {
            $drum->heated_end = now();
        }
        $drum->status = 5;
        $drum->save();

        return back()->with('status', 'Đã hoàn tất xử lý nhiệt (status=5).');
    }
    public function raloEdit(Drum $drum)
    {
        if (! (Gate::allows('6t') || Gate::allows('3t') || Gate::allows('admin'))) {
            abort(403, 'Bạn không có quyền truy cập.');
        }

        $bale = Bale::where('drum_id', $drum->id)->first();

        return view('overviews.ralo.edit', compact('drum', 'bale'));
    }
    public function raloUpdate(Request $request, Drum $drum)
    {
        if (! (Gate::allows('6t') || Gate::allows('3t') || Gate::allows('admin'))) {
            abort(403, 'Bạn không có quyền truy cập.');
        }
        $data = $request->validate([
            'press_temperature'  => 'nullable|numeric',
            'number_of_bales'    => 'nullable|integer|min:0',
            'batch_number'       => 'nullable|string|max:255',
            'batch_code'         => 'nullable|string|max:255',
            'weight'             => 'nullable|numeric',
            'cut_check'          => 'nullable|string|max:255',
            'evaluation'         => 'nullable|string|max:255',
            'expected_grade'     => 'nullable|string|max:255',
            'sample_cut_number'  => 'nullable|integer|min:0',
            'packaging_type'     => 'nullable|string|max:255',
            'storage_location'   => 'nullable|string|max:255',
            'date'               => 'nullable|date',
            'time'               => 'nullable|string|max:10',
            'action'             => 'nullable|in:save,save_mark',
        ]);

        DB::transaction(function () use ($drum, $data) {
            $bale = Bale::firstOrNew(['drum_id' => $drum->id]);
            $bale->fill($data);
            $bale->drum_id = $drum->id;
            $bale->save();
            $drum->bale_id = $bale->id;

            if (($data['action'] ?? null) === 'save_mark') {
                $drum->baled = 1;
            }
            $drum->save();
        });

        return back()->with('status', 'Đã lưu thông tin Ra lò - Ép kiện.');
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use App\Models\Batch;
use App\Models\BhckWarehouse;
use Carbon\Carbon;
use Illuminate\Support\Facades\Gate;
use App\Models\Customer;
use App\Models\Company;
use App\Models\Contract;
use App\Models\Shipment;
use Yajra\DataTables\Facades\DataTables;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\WarehouseExport;

class WarehouseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        $wares = Warehouse::whereIn('name', ['A1-BHCK', 'A2-BHCK', 'A3-BHCK', 'B1-BHCK', 'B2-BHCK', 'B3-BHCK', 'X3T-BHCK', 'X6T-BHCK'])
            ->orderBy('id', 'asc')
            ->get()
            ->groupBy('name');

        $waresWithCount = $wares->map(function ($items) {
            return [
                'items' => $items,
                'count' => $items->whereNotNull('batch_id')->count(),
                'total_bale_count' => $items->flatMap(function ($warehouse) {
                    return $warehouse->batches;
                })->sum('bale_count'),
            ];
        });



        $warehouses = Warehouse::whereIn('name', ['A1-BHCK', 'A2-BHCK', 'A3-BHCK', 'B1-BHCK', 'B2-BHCK', 'B3-BHCK', 'X3T-BHCK', 'X6T-BHCK'])
            ->whereNull('batch_id')
            ->orderBy('id', 'asc')
            ->get();

        $customers = Customer::all();

        $companyName = 'B.H.C.K';
        $company = Company::where('code', $companyName)->first();


        if ($company) {
            $batches = $company->batches()->orderBy('id', 'desc')->get();
        } else {
            $batches = collect();
        }


        $csr10_count = $company->batches()->where('expected_grade', 'CSR10')->sum('bale_count');

        // Đếm số lượng batch với expected_grade là CSR20
        $csr20_count = $company->batches()->where('expected_grade', 'CSR20')->sum('bale_count');



        $count = $batches->count();

        $total_bales = 0;

        foreach ($batches as $item) {
            $total_bales += $item->bale_count;
        }


        if (Gate::allows('khoBHCK') || Gate::allows('admin')) {
            return view('admin.warehouses.index', compact('waresWithCount', 'company', 'wares', 'batches', 'warehouses', 'customers', 'companyName', 'count', 'total_bales', 'csr10_count', 'csr20_count'));
        } else {
            abort(403, 'Bạn không có quyền truy cập.');
        }
    }

    public function indexCRCK()
    {

        $wares = Warehouse::whereIn('name', ['A1', 'A2', 'A3', 'B1', 'B2', 'B3', 'X3T', 'X6T', 'BU6T'])
            ->orderBy('id', 'asc')
            ->get()
            ->groupBy('name');

        $waresWithCount = $wares->map(function ($items) {
            return [
                'items' => $items,
                'count' => $items->whereNotNull('batch_id')->count(),
                'total_bale_count' => $items->flatMap(function ($warehouse) {
                    return $warehouse->batches;
                })->sum('bale_count'),
            ];
        });

        // dd($waresWithCount);


        $warehouses = Warehouse::whereIn('name', ['A1', 'A2', 'A3', 'B1', 'B2', 'B3', 'X3T', 'X6T', 'BU6T'])
            ->whereNull('batch_id')
            ->orderBy('id', 'asc')
            ->get();

        $customers = Customer::all();

        $companyName = 'C.R.C.K.2';
        $company = Company::where('code', $companyName)->first();


        if ($company) {
            $batches = $company->batches()->orderBy('id', 'desc')->get();
        } else {
            $batches = collect();
        }
        // dd($company->code, $warehouses);



        $csr10_count = $company->batches()->where('expected_grade', 'CSR10')->sum('bale_count');
        $csr20_count = $company->batches()->where('expected_grade', 'CSR20')->sum('bale_count');


        $count = $batches->count();

        $total_bales = 0;

        foreach ($batches as $item) {
            $total_bales += $item->bale_count;
        }

        // dd($a1);


        if (Gate::allows('khoCRCK2') || Gate::allows('admin')) {
            return view('admin.warehouses.index', compact('waresWithCount', 'company', 'wares', 'batches', 'warehouses', 'customers', 'companyName', 'count', 'total_bales', 'csr10_count', 'csr20_count'));
        } else {
            abort(403, 'Bạn không có quyền truy cập.');
        }
    }

    public function indexTNSR()
    {
        // dd(
        //     Warehouse::whereIn('name', ['TNSR'])->take(10)->get()
        // );
        $wares = Warehouse::whereIn('name', ['TNSR'])
            ->orderBy('id', 'asc')
            ->get()
            ->groupBy('name');

        $waresWithCount = $wares->map(function ($items) {
            return [
                'items' => $items,
                'count' => $items->whereNotNull('batch_id')->count(),
                'total_bale_count' => $items->flatMap(function ($warehouse) {
                    return $warehouse->batches;
                })->sum('bale_count'),
            ];
        });


        $customers = Customer::all();

        $companyName = 'TNSI';
        $company = Company::where('code', $companyName)->first();


        if ($company) {
            $batches = $company->batches;
        } else {
            $batches = collect();
        }

        $count = $batches->count();

        $warehouses = Warehouse::whereIn('name', ['TNSR'])
            ->whereNull('batch_id')
            ->orderBy('id', 'asc')
            ->get();

        $total_bales = 0;

        foreach ($batches as $item) {
            $total_bales += $item->bale_count;
        }



        $csr10_count = $company->batches()->where('expected_grade', 'CSR10')->sum('bale_count');
        $csr20_count = $company->batches()->where('expected_grade', 'CSR20')->sum('bale_count');


        if (Gate::allows('khoCRCK2') || Gate::allows('admin')) {
            return view('admin.warehouses.index', compact('waresWithCount', 'company', 'wares', 'batches', 'warehouses', 'customers', 'companyName', 'count', 'total_bales', 'csr10_count', 'csr20_count'));
        } else {
            abort(403, 'Bạn không có quyền truy cập.');
        }
    }

    public function getKhoData(Request $request)
    {
        $batch = Batch::with(['warehouse', 'company'])
            ->select([
                'id',                  // Batch ID
                'date',                // Ngày (Date)
                'batch_code',          // Mã lô (Batch Code)
                'bale_count',          // Số bành (Bale Count)
                'checked',             // Kiểm nghiệm (Checked)
                'exported',            // Trạng thái xuất kho (Exported Status)
                'expected_grade',      // Hạng dự kiến (Expected Grade)
                'sample_cut_number',   // Số mẫu cắt (Sample Cut Number)
                'packaging_type',      // Dạng đóng gói (Packaging Type)
                'warehouse_id',        // Warehouse ID (to show Nơi lưu trữ)
                'company_id',          // Công ty (Company ID)
                'banh_con_lai',          // Công ty (Company ID)
                'from_farm'
            ]);

        // Lọc theo công ty
        if ($request->filled('company')) {
            $batch->where('company_id', $request->company);
        }

        if ($request->filled('exported')) {
            $batch->where('exported', $request->exported);
        }

        // Lọc theo ngày
        if ($request->hasAny(['day', 'month', 'year'])) {
            if ($request->filled('year')) {
                $batch->whereYear('date', $request->year);
            }
            if ($request->filled('month')) {
                $batch->whereMonth('date', $request->month);
            }
            if ($request->filled('day')) {
                $batch->whereDay('date', $request->day);
            }
        }

        // Lọc theo trạng thái 'checked'
        if ($request->filled('checked')) {
            $checked = (int) $request->checked;
            if ($checked === 0) {
                $batch->where('checked', 0);
            } elseif ($checked === 2) {
                $batch->where('checked', 2);
            } elseif ($checked === 1) {
                $batch->where('checked', 1);
            }
        }

        // Lọc theo kho
        // if ($request->has('kho')) {
        //     if ($request->kho === '0') {
        //         $batch->where('warehouse_id', null);
        //     } elseif ($request->kho !== '0' && $request->kho != '') {
        //         $batch->whereHas('warehouse', function ($query) use ($request) {
        //             $query->where('name', $request->kho);
        //         });
        //     }
        // }



        if ($request->filled('farm')) {
            $batch->where('from_farm', $request->farm);
        }

        if ($request->filled('link')) {
            $batch->where('link', $request->link);
        }

        if ($request->has('nongtruong') && $request->nongtruong) {
            $batch->where('from_farm', $request->nongtruong);
        }

        $result = $batch->get();
        return DataTables::of($result)
            ->editColumn('date', function ($item) {
                return $item->date
                    ? \Carbon\Carbon::parse($item->date)->format('d-m-Y')
                    : "";
            })
            ->addColumn('house_code', function ($batch) {
                return $batch->warehouse ? $batch->warehouse->code : 'Trống';
            })
            ->addColumn('so_banh', function ($batch) {
                return isset($batch->banh_con_lai) && $batch->banh_con_lai > 0 ? $batch->banh_con_lai : $batch->bale_count;
            })
            ->make(true);
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create() {}

    public function date()
    {
        $batches = Batch::where('batch_month', 12)->get();
        foreach ($batches as $batch) {

            $date = $batch->drums && $batch->drums->isNotEmpty()
                ? \Carbon\Carbon::parse($batch->drums->last()->heated_date)->format('Y-m-d')
                : "";
            if ($date) {
                $batch->date = $date;
                $batch->save();
            }
        }

        return redirect()->back()->with('delete_success', 'Cập nhật thành công');
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request->all());

        // $request->validate([
        //    'name' => 'required|unique:warehouses,name'
        // ],[
        //     'name.unique' => 'Kho đã tồn tại'
        // ]);


        for ($row = 1; $row <= $request->rows; $row++) {

            for ($col = 1; $col <= 6; $col++) {

                $value = $request->name . '-' . $row . $col;

                Warehouse::create([

                    'name' => $request->name,
                    'code' => $value,
                ]);
            }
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
        $items = Warehouse::where('name', $id)->get();
        foreach ($items as $item) {
            $item->delete();
        }

        return redirect()->back()->with('delete_success', 'Xóa thành công');
    }


    public function change_location(Request $request)
    {
        $validatedData = $request->validate([
            'draggedItemId' => 'required|integer',
            'targetItemId' => 'required|integer',
        ]);

        $draggedItemId = $validatedData['draggedItemId'];
        $targetItemId = $validatedData['targetItemId'];

        $draggedItem = Warehouse::find($draggedItemId);
        $targetItem = Warehouse::find($targetItemId);

        if ($draggedItem && $targetItem) {
            $batch = Batch::find($draggedItem->batch_id);

            if ($batch) {
                if ($draggedItem->batch_id) {
                    $originalBatchId = $draggedItem->batch_id;
                    $draggedItem->batch_id = $targetItem->batch_id;
                    $targetItem->batch_id = $originalBatchId;

                    $batch->warehouse_id = $targetItem->id;

                    $targetItem->save();
                    $batch->save();
                    $draggedItem->save();

                    return response()->json([
                        'success' => true,
                        'drag' => $draggedItem->batch_id,
                        'target' => $targetItem->batch_id
                    ]);
                } else {
                    return response()->json([
                        'success' => false,
                        'message' => 'Không có batch_id hợp lệ'
                    ], 400);
                }
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Không tìm thấy batch!'
                ], 404);
            }
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy phần tử!'
            ], 404);
        }
    }

    public function store_location(Request $request)
    {

        $batch_id = $request->batchId;
        $lot_id = $request->slotId;

        // dd($batch_id);
        $batch = Batch::findOrFail($batch_id);

        $targetItem = Warehouse::find($lot_id);

        if ($targetItem) {

            $oldWarehouseId = $batch->warehouse_id;


            $batch->warehouse_id = $lot_id;
            $batch->save();


            $targetItem->batch_id = $batch_id;
            $targetItem->save();


            if ($oldWarehouseId !== $lot_id) {
                $oldWarehouse = Warehouse::find($oldWarehouseId);
                if ($oldWarehouse) {
                    $oldWarehouse->batch_id = null;
                    $oldWarehouse->save();
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'Lô đã được gán vào kho thành công!'
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Không có batch_id để gán'
            ], 400);
        }
    }

    public function exportWarehouses(Request $request)
    {
        if ($request->kho == "B.H.C.K") {
            $warehouses = Warehouse::with('batches')
                ->whereIn('name', ['A1-BHCK', 'A2-BHCK', 'A3-BHCK', 'B1-BHCK', 'B2-BHCK', 'B3-BHCK', 'X3T-BHCK', 'X6T-BHCK'])
                ->get(['code', 'batch_id', 'name']);
        } elseif ($request->kho == "C.R.C.K.2") {
            $warehouses = Warehouse::with('batches')
                ->whereIn('name', ['A1', 'A2', 'A3', 'B1', 'B2', 'B3', 'X3T', 'X6T', 'BU6T'])
                ->get(['code', 'batch_id', 'name']);
        } else {
            $warehouses = Warehouse::with('batch')
                ->whereIn('name', ['TNSR'])
                ->get(['code', 'batch_id', 'name']);
        }


        $data = $warehouses->map(function ($item) {

            $batch = Batch::find($item->batch_id);
            return [
                'Tên kho' => $item->name,
                'Vị trí' => $item->code,
                'Mã lô' => $batch ? $batch->batch_code : '',
            ];
        })->toArray();

        return Excel::download(new WarehouseExport($data), 'Warehouses.xlsx');
    }

    public function manuallyCheck(Request $request)
    {
        $items = explode(',', $request->batch_ids);
        foreach ($items as $item) {
            $batch = Batch::findOrFail($item);

            if ($batch->checked == 0) {
                $batch->checked = 1;
                $batch->save();
            }
        }

        return redirect()->back()->with('delete_success', 'Cập nhật thành công');
    }
}

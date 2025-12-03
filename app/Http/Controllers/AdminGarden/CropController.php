<?php

namespace App\Http\Controllers\AdminGarden;

use App\Http\Controllers\Controller;
use App\Models\ModelGarden\ActionHistory;
use App\Models\ModelGarden\Plant;
use App\Models\ModelGarden\Plot;
use App\Models\ModelGarden\Variety;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Yajra\DataTables\DataTables;

class CropController extends Controller
{
    public function index(Request $request)
    {
        $plots = Plot::all();
        $varieties = Variety::all();

        // $all_plants = Plant::with('plot', 'variety')->orderBy('id', 'desc')->get();
        // dd($all_plants);
        if ($request->ajax()) {
            $all_plants = Plant::with('plot', 'variety')
                ->when($request->filled('plot_id'), function ($q) use ($request) {
                    $q->where('plotID', $request->plot_id);
                })
                ->when($request->filled('start_date'), function ($q) use ($request) {
                    $q->whereDate('year', $request->start_date);
                })
                ->orderByDesc('id');
            return DataTables::of($all_plants)
                ->addColumn('check', function ($row) {
                    return '<input class="form-check-input" type="checkbox" id="check-' . $row->id . '" data-id="' . $row->id . '">';
                })
                ->addColumn('stt', function ($row) {
                    static $stt = 0;
                    $stt++;
                    return $stt;
                })
                ->editColumn('plantCode', function ($row) {
                    return $row->plantCode;
                })
                ->addColumn('plotID', function ($row) {
                    return $row->plot ? $row->plot->plotName : 'N/A';
                })
                ->addColumn('varietyID', function ($row) {
                    return $row->variety ? $row->variety->varietyName : 'N/A';
                })
                ->addColumn('lng', function ($row) {
                    return $row->lng;
                })
                ->addColumn('lat', function ($row) {
                    return $row->lat;
                })
                ->addColumn('statusTree', function ($row) {
                    return $row->statusTree;
                })
                ->addColumn('year', function ($row) {
                    return $row->year;
                })
                ->editColumn('status', function ($row) {
                    $statusClass = $row->status == 'Hoạt động' ? 'success' : 'danger';
                    $statusText = $row->status == 'Hoạt động' ? 'Hoạt động' : 'Không hoạt động';
                    return '<button class="badge bg-' . $statusClass . ' toggle-status" data-id="' . $row->id . '">' . $statusText . '</button>';
                })
                ->addColumn('action', function ($row) {
                    $action = '
                        <div class="d-flex gap-1">
                            <a href="/edit-crops/' . $row->id . '" class="btn btn-sm btn-primary">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteModal' . $row->id . '">
                                <i class="fas fa-trash-alt"></i>
                            </a>
                        </div>
                        <div class="modal fade" id="deleteModal' . $row->id . '" tabindex="-1" aria-labelledby="deleteModalLabel' . $row->id . '" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="deleteModalLabel' . $row->id . '">Xác Nhận Xóa</h5>
                                        <button type="button" class="btn btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        Bạn có chắc chắn có muốn xóa thông tin <span style="color: red;">' . ($row->plantCode ?? 'N/A') . '</span>?
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                                        <a href="/crops/delete/' . $row->id . '" class="btn btn-primary">Xóa</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    ';
                    return $action;
                })
                ->rawColumns(['check', 'stt', 'statusTree', 'plantCode', 'lng', 'lat', 'year', 'plotID', 'varietyID', 'status', 'action'])
                ->make(true);
        }
        return view('crops.all_crops', compact('plots', 'varieties'));
    }
    public function byPlot(Plot $plot)
    {
        $plants = Plant::with(['variety:id,varietyName'])
            ->where('plotID', $plot->id)
            ->whereNotNull('lat')->whereNotNull('lng')
            ->get(['id', 'plantCode', 'year', 'statusTree', 'lat', 'lng', 'varietyID'])
            ->map(fn($p) => [
                'id'          => $p->id,
                'plantCode'   => $p->plantCode,
                'year'        => $p->year,
                'statusTree'  => $p->statusTree,
                'lat'         => $p->lat,
                'lng'         => $p->lng,
                'varietyID'   => $p->varietyID,
                'varietyName' => optional($p->variety)->varietyName,
            ]);

        return response()->json($plants);
    }

    public function save(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'plantCode' => 'required',
            'plotID' => 'required',
            'varietyID' => 'required',
            'RF_id' => 'required',
            'year' => 'required',
            'status' => 'nullable',
            'statusTree' => 'nullable',
        ]);
        $existingCode = Plant::where('plantCode', $request->plantCode)->first();

        if ($existingCode) {
            return redirect()->back()->with(['error' => 'Mã cây này đã tồn tại!']);
        }

        // $variety = Plant::find($request->varietyID);
        // $varietyNameSlug = Str::slug($variety->varietyName, '_');
        // $prefix = '#' . $varietyNameSlug . '_';
        // do {
        //     $randomCode = $prefix . rand(100, 999);
        // } while (Plant::where('plantCode', $randomCode)->exists());
        Plant::create([
            'plantCode' => $request->plantCode,
            'varietyID' => $request->varietyID,
            'plotID' => $request->plotID,
            'year' => $request->year,
            'RF_id' => $request->RF_id,
            'statusTree' => $request->statusTree,
            'status' => $request->status ?? 'Hoạt động',
            'lat'        => $request->lat,
            'lng'        => $request->lng,
        ]);
        ActionHistory::create([
            'user_id' => Auth::id(),
            'action_type' => 'create',
            'model_type' => 'Variety',
            'details' => "Đã tạo cây: " . $request->plantCode,
        ]);
        session()->flash('message', 'Tạo cây thành công.');
        return redirect()->back();
    }
    public function edit($id)
    {
        $varietys = Variety::all();
        $plots = Plot::all();
        $crops = Plant::find($id);
        return view('crops.edit_crops', compact('crops', 'varietys', 'plots'));
    }
    public function update(Request $request, $id)
    {
        $existingVariety = Plant::where('plantCode', $request->plantCode)->where('id', '!=', $id)->first();

        // if ($existingVariety) {
        //     return redirect()->back()->with(['error' => 'Tên cây này đã tồn tại!']);
        // }

        $existingVariety = Plant::where(function ($query) use ($request, $id) {
            $query->where('plantCode', $request->plantCode);
            // $query->where('farm_name', $request->farm_name)
            //     ->orWhere('plantCode', $request->plantCode);
        })->where('id', '!=', $id)->first();

        if ($existingVariety) {
            // if ($existingVariety->farm_name === $request->farm_name) {
            //     return redirect()->back()->with(['error' => 'Tên cây này đã tồn tại!']);
            // }
            if ($existingVariety->plantCode === $request->plantCode) {
                return redirect()->back()->with(['error' => 'Mã cây này đã tồn tại!']);
            }
        }
        $plants = Plant::find($id);
        if (!$plants) {
            return redirect()->back()->with('error', 'Nông trường không tồn tại');
        }
        $request->validate([
            'plantCode' => 'required',
            'plotID' => 'required',
            'varietyID' => 'required',
            'RF_id' => 'required',
            'year' => 'required',
            'status' => 'nullable',
        ]);
        $plants->update([
            'plantCode' => $request->plantCode,
            'varietyID' => $request->varietyID,
            'lat' => $request->lat,
            'lng' => $request->lng,
            'plotID' => $request->plotID,
            'year' => $request->year,
            'RF_id' => $request->RF_id,
            'status' => $request->status,
            'statusTree' => $request->statusTree,
        ]);
        ActionHistory::create([
            'user_id' => Auth::id(),
            'action_type' => 'update',
            'model_type' => 'Variety',
            'details' => "Đã cập nhật cây: " . $plants->plantCode,
        ]);
        return redirect()->route('crops.index')->with('message', 'Cập nhật cây thành công');
    }
    public function destroy($id)
    {
        $crops = Plant::find($id);
        $crops->delete();
        Session::put('message', 'Xóa thành công.');
        return redirect()->back();
    }
    public function editMultiple(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'integer',
        ]);

        $crops = Plant::whereIn('id', $request->ids)->get();

        foreach ($crops as $farm) {
            $farm->status = ($farm->status === 'Hoạt động') ? 'Không hoạt động' : 'Hoạt động';
            $farm->save();
        }
        return response()->json(['message' => 'Thành Công']);
    }
    public function deleteMultiple(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'integer',
        ]);
        $cropsToDelete = Plant::whereIn('id', $request->ids)->get();

        Plant::whereIn('id', $request->ids)->delete();

        foreach ($cropsToDelete as $p) {
            ActionHistory::create([
                'user_id' => Auth::id(),  // ID của người thực hiện hành động
                'action_type' => 'delete',  // Loại hành động "delete"
                'model_type' => 'Variety',  // Model "Variety"
                'details' => "Đã xóa cây: " . $p->plantCode,
            ]);
        }
        return response()->json([
            'message' => 'Xóa thành công các cây được chọn.',
            'deleted_ids' => $request->ids
        ]);
    }
    public function toggleStatus(Request $request)
    {
        $p = Plant::find($request->id);
        if ($p) {
            $p->status = $p->status == 'Hoạt động' ? 'Không hoạt động' : 'Hoạt động';
            $p->save();
            return response()->json(['success' => true, 'status' => $p->status]);
        } else {
            return response()->json(['success' => false]);
        }
    }
    public function meta()
    {
        return response()->json([
            'varieties' => Plant::whereNotNull('varietyName')
                ->distinct()->orderBy('varietyName')->pluck('varietyName'),
            'years' => Plant::whereNotNull('year')
                ->distinct()->orderBy('year')->pluck('year'),
        ]);
    }

    public function search(Request $r)
    {
        $q    = trim((string)$r->q);
        $st   = $r->status;
        $va   = $r->variety;
        $yr   = $r->year;
        $plot = $r->plotId;
        $bbox = $r->bbox; // "xmin,ymin,xmax,ymax" (ở SR của view: WebMercator)

        $rows = Plant::query()
            ->select(['id', 'plot_id as plotID', 'plantCode', 'varietyName', 'year', 'statusTree', 'lat', 'lng'])
            ->when($q,  fn($qq) => $qq->where('plantCode', 'like', "%$q%"))
            ->when($st, fn($qq) => $qq->where('statusTree', $st))
            ->when($va, fn($qq) => $qq->where('varietyName', $va))
            ->when($yr, fn($qq) => $qq->where('year', $yr))
            ->when($plot, fn($qq) => $qq->where('plot_id', $plot))
            ->limit(1000)
            ->get();

        return response()->json($rows);
    }
}

<?php

namespace App\Http\Controllers\AdminGarden;

use App\Http\Controllers\Controller;
use App\Models\ModelGarden\ActionHistory;
use App\Models\ModelGarden\Category;
use App\Models\ModelGarden\UnitOfMeasure;
use App\Models\ModelGarden\WareHouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Yajra\DataTables\DataTables;

class WarehousesController extends Controller
{
    public function index(Request $request)
    {
        $warehouses = WareHouse::all();

        $all_warehouses = WareHouse::all();
        // dd($all_warehouses);
        if ($request->ajax()) {
            return DataTables::of($all_warehouses)
                ->addColumn('check', function ($row) {
                    return '<input class="form-check-input" type="checkbox" id="check-' . $row->id . '" data-id="' . $row->id . '">';
                })
                ->addColumn('stt', function ($row) {
                    static $stt = 0;
                    $stt++;
                    return $stt;
                })
                ->editColumn('name', function ($row) {
                    return $row->name;
                })
                ->editColumn('code', function ($row) {
                    return $row->code;
                })
                ->editColumn('status', function ($row) {
                    $statusClass = $row->status == 'Hoạt động' ? 'success' : 'danger';
                    $statusText = $row->status == 'Hoạt động' ? 'Hoạt động' : 'Không hoạt động';
                    return '<button class="badge bg-' . $statusClass . ' toggle-status" data-id="' . $row->id . '">' . $statusText . '</button>';
                })
                ->addColumn('action', function ($row) {
                    $action = '
                        <div class="d-flex gap-1">
                            <a href="/edit-warehouses/' . $row->id . '" class="btn btn-sm btn-primary">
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
                                        Bạn có chắc chắn có muốn xóa thông tin <span style="color: red;">' . ($row->name ?? 'N/A') . '</span>?
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                                        <a href="/warehouses/delete/' . $row->id . '" class="btn btn-primary">Xóa</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    ';
                    return $action;
                })
                ->rawColumns(['check', 'stt', 'name', 'code', 'status', 'action'])
                ->make(true);
        }
        return view('warehouses.all_warehouses', compact('warehouses'));
    }
    public function save(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'name' => 'required',
            'code' => 'required',
            'status' => 'nullable',
        ]);
        // $existingWareHouse = WareHouse::where('farm_name', $request->farm_name)->first();
        $existingCode = WareHouse::where('code', $request->code)->first();

        if ($existingCode) {
            return redirect()->back()->with(['error' => 'Mã kho này đã tồn tại!']);
        }
        // if ($existingWareHouse) {
        //     return redirect()->back()->with(['error' => 'Tên kho này đã tồn tại!']);
        // }

        // $farmNameSlug = Str::slug($request->farm_name, '_');
        // $prefix = '#' . $farmNameSlug . '_';
        // do {
        //     $randomCode = $prefix . rand(100, 999);
        // } while (WareHouse::where('farm_code', $randomCode)->exists());
        WareHouse::create([
            'name' => $request->name,
            'code' => $request->code,
            'status' => $request->status ?? 'Hoạt động',
        ]);
        ActionHistory::create([
            'user_id' => Auth::id(),
            'action_type' => 'create',
            'model_type' => 'WareHouse',
            'details' => "Đã tạo kho: " . $request->name . " với mã: " . $request->code,
        ]);
        session()->flash('message', 'Tạo kho thành công.');
        return redirect()->back();
    }
    public function edit($id)
    {
        $warehouses = WareHouse::find($id);
        return view('warehouses.edit_warehouses', compact('warehouses'));
    }
    public function update(Request $request, $id)
    {
        $existingWareHouse = WareHouse::where('name', $request->name)->where('id', '!=', $id)->first();

        if ($existingWareHouse) {
            return redirect()->back()->with(['error' => 'Tên kho này đã tồn tại!']);
        }

        $existingWareHouse = WareHouse::where(function ($query) use ($request, $id) {
            $query->where('name', $request->name)
                ->orWhere('code', $request->code);
        })->where('id', '!=', $id)->first();

        if ($existingWareHouse) {
            if ($existingWareHouse->name === $request->name) {
                return redirect()->back()->with(['error' => 'Tên kho này đã tồn tại!']);
            }
            if ($existingWareHouse->farm_code === $request->farm_code) {
                return redirect()->back()->with(['error' => 'Mã kho này đã tồn tại!']);
            }
        }
        $warehouses = WareHouse::find($id);
        if (!$warehouses) {
            return redirect()->back()->with('error', 'Kho không tồn tại');
        }
        $request->validate([
            'name' => 'required',
            'code' => 'required',
            'status' => 'nullable',
        ]);
        $warehouses->update([
            'name' => $request->name,
            'code' => $request->code,
            'status' => $request->status,
        ]);
        ActionHistory::create([
            'user_id' => Auth::id(),
            'action_type' => 'update',
            'model_type' => 'WareHouse',
            'details' => "Đã cập nhật kho: " . $warehouses->name,
        ]);
        return redirect()->route('warehouses.index')->with('message', 'Cập nhật kho thành công');
    }
    public function destroy($id)
    {
        $warehouses = WareHouse::find($id);
        $warehouses->delete();
        Session::put('message', 'Xóa thành công.');
        return redirect()->back();
    }
    public function editMultiple(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'integer',
        ]);

        $warehouses = WareHouse::whereIn('id', $request->ids)->get();

        foreach ($warehouses as $farm) {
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
        $warehousesToDelete = WareHouse::whereIn('id', $request->ids)->get();

        WareHouse::whereIn('id', $request->ids)->delete();

        foreach ($warehousesToDelete as $farm) {
            ActionHistory::create([
                'user_id' => Auth::id(),  // ID của người thực hiện hành động
                'action_type' => 'delete',  // Loại hành động "delete"
                'model_type' => 'WareHouse',  // Model "WareHouse"
                'details' => "Đã xóa kho: " . $farm->farm_name . " với mã: " . $farm->farm_code,
            ]);
        }
        return response()->json([
            'message' => 'Xóa thành công các kho được chọn.',
            'deleted_ids' => $request->ids
        ]);
    }
    public function toggleStatus(Request $request)
    {
        $farm = WareHouse::find($request->id);
        if ($farm) {
            $farm->status = $farm->status == 'Hoạt động' ? 'Không hoạt động' : 'Hoạt động';
            $farm->save();
            return response()->json(['success' => true, 'status' => $farm->status]);
        } else {
            return response()->json(['success' => false]);
        }
    }

    public function index_u(Request $request)
    {
        $all_units = UnitOfMeasure::orderBy('id', 'desc')->get();
        if ($request->ajax()) {
            return DataTables::of($all_units)
                ->addColumn('check', function ($row) {
                    return '<input class="form-check-input" type="checkbox" id="check-' . $row->id . '" data-id="' . $row->id . '">';
                })
                ->addColumn('stt', function ($row) {
                    static $stt = 0;
                    $stt++;
                    return $stt;
                })
                ->editColumn('name', function ($row) {
                    return $row->name;
                })
                ->editColumn('name', function ($row) {
                    return $row->name;
                })
                ->editColumn('status', function ($row) {
                    $statusClass = $row->status == 'Hoạt động' ? 'success' : 'danger';
                    $statusText = $row->status == 'Hoạt động' ? 'Hoạt động' : 'Không hoạt động';
                    return '<button class="badge bg-' . $statusClass . ' toggle-status_u" data-id="' . $row->id . '">' . $statusText . '</button>';
                })
                ->addColumn('action', function ($row) {
                    $action = '
                        <div class="d-flex gap-1">
                            <a href="/edit-units/' . $row->id . '" class="btn btn-sm btn-primary">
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
                                        Bạn có chắc chắn có muốn xóa thông tin <span style="color: red;">' . ($row->name ?? 'N/A') . '</span>?
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                                        <a href="/units/delete/' . $row->id . '" class="btn btn-primary">Xóa</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    ';
                    return $action;
                })
                ->rawColumns(['check', 'stt', 'name', 'code', 'status', 'action'])
                ->make(true);
        }
        return view('units.all_units');
    }
    public function save_u(Request $request)
    {
        $request->validate([
            'code' => 'required',
            'name' => 'required',
            'status' => 'nullable',
        ]);
        $existingCode = UnitOfMeasure::where('name', $request->name)->first();

        if ($existingCode) {
            return redirect()->back()->with(['error' => 'Tên đơn vị vật tư này đã tồn tại!']);
        }

        UnitOfMeasure::create([
            'code' => $request->code,
            'name' => $request->name,
            'status' => $request->status ?? 'Hoạt động',
        ]);
        ActionHistory::create([
            'user_id' => Auth::id(),
            'action_type' => 'create',
            'model_type' => 'unitOfMeasure',
            'details' => "Đã tạo đơn vị vật tư: " . $request->name . " với mã: " . $request->code,
        ]);
        session()->flash('message', 'Tạo đơn vị vật tư thành công.');
        return redirect()->back();
    }
    public function edit_u($id)
    {
        $units = UnitOfMeasure::find($id);
        return view('units.edit_units', compact('units'));
    }
    public function update_u(Request $request, $id)
    {
        $existingUnitOfMeasure = UnitOfMeasure::where('name', $request->name)->where('id', '!=', $id)->first();


        $existingUnitOfMeasure = UnitOfMeasure::where(function ($query) use ($request, $id) {
            $query->where('name', $request->name);
        })->where('id', '!=', $id)->first();
        if ($existingUnitOfMeasure) {
            if ($existingUnitOfMeasure->name === $request->name) {
                return redirect()->back()->with(['error' => 'Đơn vị này đã tồn tại!']);
            }
        }
        $units = UnitOfMeasure::find($id);
        if (!$units) {
            return redirect()->back()->with('error', 'Đơn vị không tồn tại');
        }
        $request->validate([
            'code' => 'nullable',
            'name' => 'nullable',
            'status' => 'nullable',
        ]);
        $units->update([
            'code' => $request->code,
            'name' => $request->name,
            'status' => $request->status,
        ]);

        ActionHistory::create([
            'user_id' => Auth::id(),
            'action_type' => 'update',
            'model_type' => 'unitOfMeasure',
            'details' => "Đã cập nhật đơn vị vật tư: " . $units->name . " (ID: " . $units->id . ")",
        ]);
        return redirect()->route('units.index')->with('message', 'Cập nhật đơn vị vật tư thành công');
    }
    public function destroy_u($id)
    {
        $units = UnitOfMeasure::find($id);
        $units->delete();
        Session::put('message', 'Xóa thành công.');
        return redirect()->back();
    }
    public function editMultiple_u(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'integer',
        ]);

        $units = UnitOfMeasure::whereIn('id', $request->ids)->get();

        foreach ($units as $unit) {
            $unit->status = ($unit->status === 'Hoạt động') ? 'Không hoạt động' : 'Hoạt động';
            $unit->save();
        }
        return response()->json(['message' => 'Thành Công']);
    }
    public function deleteMultiplu_u(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'integer',
        ]);
        $unitDL = UnitOfMeasure::whereIn('id', $request->ids)->get();

        UnitOfMeasure::whereIn('id', $request->ids)->delete();
        foreach ($unitDL as $c) {
            ActionHistory::create([
                'user_id' => Auth::id(),
                'action_type' => 'delete',
                'model_type' => 'UnitOfMeasure',
                'details' => "Đã xóa đơn vị vật tư: " . $c->name . " với mã: " . $c->c_code,
            ]);
        }
        return response()->json([
            'message' => 'Xóa thành công các đơn vị vật tư được chọn.',
            'deleted_ids' => $request->ids
        ]);
    }
    public function toggleStatus_u(Request $request)
    {
        $unit = UnitOfMeasure::find($request->id);
        if ($unit) {
            $unit->status = $unit->status == 'Hoạt động' ? 'Không hoạt động' : 'Hoạt động';
            $unit->save();
            return response()->json(['success' => true, 'status' => $unit->status]);
        } else {
            return response()->json(['success' => false]);
        }
    }

    public function index_c(Request $request)
    {
        $warehouses = WareHouse::all();
        $categories = Category::with('warehouse')->orderBy('id', 'desc')->get();
        // dd($all_categories);
        if ($request->ajax()) {
            return DataTables::of($categories)
                ->addColumn('check', function ($row) {
                    return '<input class="form-check-input" type="checkbox" id="check-' . $row->id . '" data-id="' . $row->id . '">';
                })
                ->addColumn('stt', function ($row) {
                    static $stt = 0;
                    $stt++;
                    return $stt;
                })
                ->editColumn('name', function ($row) {
                    return $row->name;
                })
                ->editColumn('warehouseID', function ($row) {
                    return $row->warehouse->name;
                })
                ->editColumn('parentID', function ($row) {
                    return $row->parentID;
                })
                ->editColumn('status', function ($row) {
                    $statusClass = $row->status == 'Hoạt động' ? 'success' : 'danger';
                    $statusText = $row->status == 'Hoạt động' ? 'Hoạt động' : 'Không hoạt động';
                    return '<button class="badge bg-' . $statusClass . ' toggle-status_c" data-id="' . $row->id . '">' . $statusText . '</button>';
                })
                ->addColumn('action', function ($row) {
                    $action = '
                        <div class="d-flex gap-1">
                            <a href="/edit-categories/' . $row->id . '" class="btn btn-sm btn-primary">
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
                                        Bạn có chắc chắn có muốn xóa thông tin <span style="color: red;">' . ($row->name ?? 'N/A') . '</span>?
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                                        <a href="/categories/delete/' . $row->id . '" class="btn btn-primary">Xóa</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    ';
                    return $action;
                })
                ->rawColumns(['check', 'stt', 'name', 'warehouseID', 'parentID', 'status', 'action'])
                ->make(true);
        }
        return view('category.all_categories', compact('categories', 'warehouses'));
    }
    public function save_c(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'name' => 'required|string|max:255',
            'warehouseID' => 'required',
            'parentID' => 'nullable',
            'status' => 'nullable',
        ]);
        $existingCode = Category::where('name', $request->name)->first();

        if ($existingCode) {
            return redirect()->back()->with(['error' => 'Mã danh mục vật tư này đã tồn tại!']);
        }
        Category::create([
            'name' => $request->name,
            'warehouseID' => $request->warehouseID,
            'parentID' => $request->parentID,
            'status' => $request->status ?? 'Hoạt động',
        ]);
        ActionHistory::create([
            'user_id' => Auth::id(),
            'action_type' => 'create',
            'model_type' => 'Category',
            'details' => "Đã tạo danh mục vật tư: " . $request->name . " với mã: " . $request->code,
        ]);
        session()->flash('message', 'Tạo danh mục vật tư thành công.');
        return redirect()->back();
    }
    public function edit_c($id)
    {
        $warehouses = WareHouse::all();
        $categories = Category::find($id);
        $allCategories = Category::where('id', '!=', $categories->id)->get();
        return view('category.edit_categories', compact('categories', 'warehouses', 'allCategories'));
    }
    public function update_c(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        // Kiểm tra trùng tên (trừ chính nó)
        $existingName = Category::where('name', $request->name)
            ->where('id', '!=', $id)
            ->first();
        if ($existingName) {
            return redirect()->back()->with('error', 'Tên danh mục vật tư này đã tồn tại!');
        }

        $existingCode = Category::where('name', $request->name)
            ->where('id', '!=', $id)
            ->first();
        if ($existingCode) {
            return redirect()->back()->with('error', 'Mã danh mục này đã tồn tại!');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'warehouseID' => 'required',
            'parentID' => 'nullable',
            'status' => 'nullable',
        ]);

        $category->update([
            'name' => $request->name,
            // 'code' => $request->code,
            'warehouseID' => $request->warehouseID,
            // 'parentID' => $request->parentID,
            'status' => $request->status,
        ]);

        // Ghi log lịch sử
        ActionHistory::create([
            'user_id' => Auth::id(),
            'action_type' => 'update',
            'model_type' => 'Category',
            'details' => "Đã cập nhật danh mục: " . $category->name . " (ID: " . $category->id . ")",
        ]);

        return redirect()->route('categories.index')->with('message', 'Cập nhật danh mục thành công');
    }

    public function destroy_c($id)
    {
        $categories = Category::find($id);
        $categories->delete();
        Session::put('message', 'Xóa thành công.');
        return redirect()->back();
    }
    public function editMultiple_c(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'integer',
        ]);

        $categories = Category::whereIn('id', $request->ids)->get();

        foreach ($categories as $c) {
            $c->status = ($c->status === 'Hoạt động') ? 'Không hoạt động' : 'Hoạt động';
            $c->save();
        }
        return response()->json(['message' => 'Thành Công']);
    }
    public function deleteMultiple_c(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'integer',
        ]);
        $categoriesToDelete = Category::whereIn('id', $request->ids)->get();

        Category::whereIn('id', $request->ids)->delete();

        foreach ($categoriesToDelete as $c) {
            ActionHistory::create([
                'user_id' => Auth::id(),
                'action_type' => 'delete',
                'model_type' => 'Category',
                'details' => "Đã xóa danh mục vật tư: " . $c->name . " với mã: " . $c->c_code,
            ]);
        }
        return response()->json([
            'message' => 'Xóa thành công các danh mục vật tư được chọn.',
            'deleted_ids' => $request->ids
        ]);
    }
    public function toggleStatus_c(Request $request)
    {
        $c = Category::find($request->id);
        if ($c) {
            $c->status = $c->status == 'Hoạt động' ? 'Không hoạt động' : 'Hoạt động';
            $c->save();
            return response()->json(['success' => true, 'status' => $c->status]);
        } else {
            return response()->json(['success' => false]);
        }
    }
}

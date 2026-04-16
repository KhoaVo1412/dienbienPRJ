<?php

namespace App\Http\Controllers\AdminGarden;

use App\Http\Controllers\Controller;
use App\Models\ActionHistory;
use App\Models\DiseasePlant;
use App\Models\GenTask;
use App\Models\InventoryStock;
use App\Models\MaterialProposal;
use App\Models\Product;
use App\Models\TaskProductProposal;
use App\Models\MaterialProposalItem;
use App\Models\UnitOfMeasure;
use App\Models\WareHouseGD;
use App\Models\Work;
use App\Services\InventoryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\ValidationException;
use Yajra\DataTables\DataTables;

class MaterialProposalController extends Controller
{
    public function index(Request $request)
    {
        $query = MaterialProposal::with('creator')->orderBy('id', 'desc');

        if ($request->has('status') && $request->status != '' && $request->status != 'all') {
             if ($request->status == 'pending') {
                 $query->whereIn('status', ['Chờ duyệt', 'Chưa duyệt']); // Handle potential variations
             } elseif ($request->status == 'completed') {
                 $query->where('status', 'Duyệt');
             } elseif ($request->status == 'rejected') {
                 $query->where('status', 'Từ chối');
             } else {
                 $query->where('status', $request->status);
             }
        }

        if ($request->has('start_date') && $request->start_date != '') {
            $query->whereDate('proposalDate', '>=', $request->start_date);
        }

        if ($request->has('end_date') && $request->end_date != '') {
            $query->whereDate('proposalDate', '<=', $request->end_date);
        }

        $all_materialproposals = $query->get();

        if ($request->ajax()) {
            return DataTables::of($all_materialproposals)
                ->addColumn('check', function ($row) {
                    return '<input class="form-check-input" type="checkbox" id="check-' . $row->id . '" data-id="' . $row->id . '">';
                })
                ->addColumn('stt', function ($row) {
                    static $stt = 0;
                    $stt++;
                    return $stt;
                })
                ->editColumn('proposaName', function ($row) {
                    return $row->proposaName;
                })
                ->editColumn('proposalDate', function ($row) {
                    return $row->proposalDate->format('d/m/Y');
                })
                ->addColumn('approvalDate', function ($row) {
                    return $row->approvalDate->format('d/m/Y');
                })
                ->addColumn('created_by', function ($row) {
                    return $row->creator ? $row->creator->name : 'N/A';
                })
                ->editColumn('status', function ($row) {
                    $statusClass = $row->status == 'Duyệt' ? 'success' : 'danger';
                    $statusText = $row->status == 'Duyệt' ? 'Duyệt' : 'Chưa duyệt';
                    return '<button class="badge bg-' . $statusClass . ' toggle-status" data-id="' . $row->id . '">' . $statusText . '</button>';
                })
                ->addColumn('action', function ($row) {
                    $action = '
                        <div class="d-flex gap-1">
                            <a href="/edit-materialproposals/' . $row->id . '" class="btn btn-sm btn-primary">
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
                                        Bạn có chắc chắn có muốn xóa thông tin <span style="color: red;">' . ($row->proposalName ?? 'N/A') . '</span>?
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                                        <a href="/materialproposals/delete/' . $row->id . '" class="btn btn-primary">Xóa</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    ';
                    return $action;
                })
                ->rawColumns(['check', 'stt', 'proposaName', 'proposalDate', 'approvalDate', 'created_by', 'status', 'action'])
                ->with([
                    'allCount' => MaterialProposal::count(),
                    'pendingCount' => MaterialProposal::whereIn('status', ['Chờ duyệt', 'Chưa duyệt'])->count(),
                    'approvedCount' => MaterialProposal::where('status', 'Duyệt')->count(),
                    'rejectedCount' => MaterialProposal::where('status', 'Từ chối')->count(),
                ])
                ->make(true);
        }
        return view('Dxcb.all_Cb');
    }
    public function add(Request $request)
    {
        $warehouses = WareHouseGD::where('id', 1)->get(['id', 'name']);
        $works      = Work::all();
        $diseaseplant = DiseasePlant::all();
        return view('Dxcb.add_Cb', compact('warehouses', 'works', 'diseaseplant'));
    }
    public function save(Request $request)
    {
        $validated = $request->validate([
            'proposaName'    => 'required|string|max:255',
            'proposalDate'   => 'nullable|date',
            'approvalDate'   => 'nullable|date',
            'diseaseplantID' => 'nullable|integer',
            'status'         => 'nullable|string',
            'reason'         => 'nullable|string',

            'items'               => 'required|array|min:1',
            'items.*.id'          => 'nullable|integer',
            'items.*.productID'   => 'required|integer|exists:products,id',
            'items.*.warehouseID' => 'required|integer|exists:ware_houses,id',
            'items.*.unit'        => 'required|integer|exists:unit_of_measures,id',
            'items.*.quantity'    => 'required|numeric|min:0.000001',
            'items.*.note'        => 'nullable|string',
        ]);
        foreach ($validated['items'] as $i => $it) {
            $exists = InventoryStock::where('warehouseID', $it['warehouseID'])
                ->where('productID',   $it['productID'])
                ->where('unitID',      $it['unit'])
                ->exists();

            if (!$exists) {
                throw ValidationException::withMessages([
                    "items.$i.unit" => "Dòng " . ($i + 1) . ": Đơn vị không tồn tại trong tồn kho của vật tư/kho đã chọn.",
                ]);
            }
        }
        DB::transaction(function () use ($validated) {
            $proposal = MaterialProposal::create([
                'proposaName'   => $validated['proposaName'],
                'proposalDate'  => $validated['proposalDate'] ?? null,
                'approvalDate'  => $validated['approvalDate'] ?? null,
                'diseaseplantID' => $validated['diseaseplantID'] ?? null,
                'status'        => $validated['status'] ?? 'Chờ duyệt',
                'created_by'    => Auth::id(),
                'reason'        => $validated['reason'] ?? null,
            ]);
            $logDetails = "Đã tạo đề xuất: {$validated['proposaName']}<br>";
            foreach ($validated['items'] as $item) {
                MaterialProposalItem::create([
                    'material_proposal_id' => $proposal->id,
                    'warehouseID'          => $item['warehouseID'],
                    'productID'            => $item['productID'],
                    'materialQuantity'     => $item['quantity'],
                    'unitID'               => $item['unit'],
                    'note'                 => $item['note'] ?? null,
                    'status'               => 'Chờ duyệt',
                ]);
                $product  = Product::find($item['productID']);
                $warehouse = WareHouseGD::find($item['warehouseID']);
                $unit      = UnitOfMeasure::find($item['unit']);

                $logDetails .= "- {$product->name} ({$item['quantity']} {$unit->name}) tại kho {$warehouse->name}";
                if (!empty($item['note'])) {
                    $logDetails .= " | Ghi chú: {$item['note']}";
                }
                $logDetails .= "<br>";
            }

            ActionHistory::create([
                'user_id'     => Auth::id(),
                'action_type' => 'create',
                'model_type'  => 'MaterialProposal',
                'details'     => $logDetails,
            ]);
        });
        return redirect()
            ->route('materialproposals.index')
            ->with('message', 'Tạo đề xuất thành công');
    }
    public function edit($id)
    {
        $warehouses = WareHouseGD::where('id', 1)->get();
        $units = UnitOfMeasure::all();
        $diseaseplants = DiseasePlant::all();
        $proposal = MaterialProposal::with('creator', 'items')->findOrFail($id);
        $products = Product::all();
        $works = Work::all();
        // dd($proposal);
        return view('Dxcb.edit_Cb', compact('warehouses', 'units', 'proposal', 'products', 'works', 'diseaseplants'));
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'proposaName'  => 'required|string|max:255',
            'proposalDate' => 'nullable',
            'approvalDate' => 'nullable',
            'diseaseplantID'  => 'nullable|integer',
            'status'       => 'nullable|string',
            'reason'       => 'nullable|string',

            'items'               => 'required|array|min:1',
            'items.*.id'          => 'nullable|integer',
            'items.*.productID'   => 'required|integer|exists:products,id',
            'items.*.warehouseID' => 'required|integer|exists:ware_houses,id',
            'items.*.unitID'      => 'required',
            'items.*.quantity'    => 'required|numeric|min:0.000001',
            'items.*.note'        => 'nullable|string',
        ]);

        $exists = MaterialProposal::where('proposaName', $request->proposaName)
            ->where('id', '!=', $id)
            ->exists();
        if ($exists) {
            return back()->with(['error' => 'Đề xuất này đã tồn tại!'])->withInput();
        }

        return DB::transaction(function () use ($request, $id) {
            $proposal = MaterialProposal::lockForUpdate()->find($id);
            if (!$proposal) {
                return back()->with('error', 'Đề xuất không tồn tại');
            }

            $proposal->update([
                'proposaName'    => $request->proposaName,
                'proposalDate'   => $request->proposalDate,
                'approvalDate'   => $request->approvalDate,
                'diseaseplantID'    => $request->diseaseplantID,
                'status'         => $request->status ?? $proposal->status,
                'reason'         => $request->reason,
            ]);

            $oldIDs = $proposal->items()->pluck('id')->toArray();
            $newIDs = [];

            foreach ($request->items as $item) {
                $payload = [
                    'material_proposal_id'   => $proposal->id,
                    'productID'        => $item['productID'],
                    'warehouseID'      => $item['warehouseID'],
                    'unitID'           => $item['unitID'],
                    'materialQuantity' => $item['quantity'],
                    'note'             => $item['note'] ?? null,
                ];
                if (!empty($item['id'])) {
                    $existingItem = MaterialProposalItem::where('id', $item['id'])
                        ->where('material_proposal_id', $proposal->id)
                        ->first();
                    if ($existingItem) {
                        $existingItem->update($payload);
                        $newIDs[] = $existingItem->id;
                    }
                } else {
                    $newItem = MaterialProposalItem::create($payload);
                    $newIDs[] = $newItem->id;
                }
            }

            // Xoá dòng không còn trong form
            $toDelete = array_diff($oldIDs, $newIDs);
            if (!empty($toDelete)) {
                MaterialProposalItem::whereIn('id', $toDelete)->delete();
            }

            // Log
            ActionHistory::create([
                'user_id'     => Auth::id(),
                'action_type' => 'update',
                'model_type'  => 'Workp',
                'details'     => "Đã cập nhật đề xuất: " . $proposal->proposaName,
            ]);

            return redirect()->route('materialproposals.index')->with('message', 'Cập nhật đề xuất thành công');
        });
    }

    public function destroy($id)
    {
        $workps = MaterialProposal::find($id);
        if ($workps) {
            $workps->delete();
        }
        Session::put('message', 'Xóa thành công.');
        return redirect()->back();
    }
    public function editMultiple(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'integer',
        ]);

        $workps = MaterialProposal::whereIn('id', $request->ids)->get();

        foreach ($workps as $w) {
            if ($w->status !== 'Duyệt') {
                $w->status = 'Duyệt';
                $w->approvalDate = now();
                $w->save();
            }
        }
        return response()->json(['message' => 'Thành Công']);
    }
    public function deleteMultiple(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'integer',
        ]);
        $workpsToDelete = MaterialProposal::whereIn('id', $request->ids)->get();

        MaterialProposal::whereIn('id', $request->ids)->delete();

        foreach ($workpsToDelete as $w) {
            ActionHistory::create([
                'user_id' => Auth::id(),  // ID của người thực hiện hành động
                'action_type' => 'delete',  // Loại hành động "delete"
                'model_type' => 'MaterialProposal',  // Model "Workp"
                'details' => "Đã xóa đề xuất vật tư (CB): " . $w->proposaName,
            ]);
        }
        return response()->json([
            'message' => 'Xóa thành công các đề xuất được chọn.',
            'deleted_ids' => $request->ids
        ]);
    }
    public function toggleStatus(Request $request, InventoryService $inventoryService)
    {
        $request->validate([
            'id' => 'required|integer|exists:material_proposals,id',
        ]);

        try {
            return DB::transaction(function () use ($request, $inventoryService) {
                /** @var \App\Models\MaterialProposal $proposal */
                $proposal = MaterialProposal::lockForUpdate()->find($request->id);

                if (!$proposal) {
                    return response()->json(['success' => false, 'message' => 'Không tìm thấy đề xuất.'], 404);
                }

                if ($proposal->status === 'Duyệt') {
                    return response()->json(['success' => false, 'message' => 'Đề xuất này đã được duyệt trước đó.'], 422);
                }
 
                $next = 'Duyệt';

                $items = MaterialProposalItem::where('material_proposal_id', $proposal->id)->get();

                if ($next === 'Duyệt') {
                    // Trừ tồn kho
                    foreach ($items as $it) {
                        $inventoryService->record('export', [
                            'productID'   => $it->productID,
                            'warehouseID' => $it->warehouseID,
                            'unitID'      => $it->unitID,
                            'quantity'    => $it->materialQuantity,
                            'reference'   => $proposal,
                            'code'        => $proposal->proposaName,
                            'note'        => "Duyệt đề xuất #{$proposal->id}",
                            'date'        => now(),
                        ]);

                        $it->status = 'Duyệt';
                        $it->save();
                    }
                } else {
                    // Hoàn tồn kho (Nhập lại)
                    foreach ($items as $it) {
                        $inventoryService->record('import', [
                            'productID'   => $it->productID,
                            'warehouseID' => $it->warehouseID,
                            'unitID'      => $it->unitID,
                            'quantity'    => $it->materialQuantity,
                            'reference'   => $proposal,
                            'code'        => $proposal->proposaName,
                            'note'        => "Hủy duyệt đề xuất #{$proposal->id} - Hoàn tồn",
                            'date'        => now(),
                        ]);

                        $it->status = 'Chờ duyệt';
                        $it->save();
                    }
                }

                $proposal->status = $next;
                $proposal->approvalDate = now();
                $proposal->save();

                ActionHistory::create([
                    'user_id' => Auth::id(),
                    'action_type' => 'status_update',
                    'model_type' => 'MaterialProposal',
                    'details' => "Đã duyệt đề xuất vật tư (CB) #{$proposal->id} ({$proposal->proposaName}). Trạng thái: {$next}",
                ]);

                return response()->json([
                    'success' => true,
                    'status' => $proposal->status,
                    'message' => $next === 'Duyệt'
                        ? 'Đã duyệt và trừ tồn kho thành công.'
                        : 'Đã chuyển về trạng thái Chờ duyệt và hoàn lại tồn kho.'
                ]);
            });
        } catch (\InvalidArgumentException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        } catch (\Throwable $e) {
            report($e);
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra: ' . $e->getMessage(),
            ], 500);
        }
    }
}

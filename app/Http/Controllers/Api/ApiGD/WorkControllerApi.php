<?php

namespace App\Http\Controllers\Api\ApiGD;

use App\Http\Controllers\Controller;
use App\Models\ActionHistory;
use App\Models\Duty;
use App\Models\Evaluate;
use App\Models\GenTask;
use App\Models\Picking;
use App\Models\Plant;
use App\Models\ProductPicking;
use App\Models\TaskProductProposal;
use App\Models\TaskProductProposalProduct;
use App\Models\Team;
use App\Models\Work;
use App\Models\Worker;
use App\Models\InventoryStock;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Throwable;

class WorkControllerApi extends Controller
{
    public function typeWorks()
    {

        $all_typeWs = Work::all();
        if ($all_typeWs->isNotEmpty()) {

            return response()->json([
                'data' => $all_typeWs,
                'status' => 200,
                'message' => 'Loại công việc.',
            ]);
        }
        return response()->json([
            'success' => false,
            'data' => 'Không tìm thấy dữ liệu.',
        ]);
    }
    public function gentasks()
    {

        $all_gentask = GenTask::with('work', 'worker', 'worker.team', 'worker.duty')->orderBy('id', 'desc')->get();
        if ($all_gentask->isNotEmpty()) {

            return response()->json([
                'data' => $all_gentask,
                'data' => $all_gentask->map(function ($g) {
                    $g->typeWork = $g->work->workName;
                    $g->nameWorker = $g->worker->name;
                    return $g;
                }),
                'status' => 200,
                'message' => 'Danh sách công việc.',
            ]);
        }
        return response()->json([
            'success' => false,
            'data' => 'Không tìm thấy dữ liệu.',
        ]);
    }
    public function store(Request $request)
    {
        try {
            if ($p = $request->input('priority')) {
                $map = [
                    'cao' => 'Cao',
                    'high' => 'Cao',
                    'trung bình' => 'Trung bình',
                    'trungbinh' => 'Trung bình',
                    'medium' => 'Trung bình',
                    'khẩn cấp' => 'Khẩn cấp',
                    'khan cap' => 'Khẩn cấp',
                    'urgent' => 'Khẩn cấp',
                    'thấp' => 'Thấp',
                    'thap' => 'Thấp',
                    'low' => 'Thấp',
                ];
                $request->merge(['priority' => $map[mb_strtolower($p)] ?? $p]);
            }

            // --- Validate
            $data = $request->validate([
                'workID'      => 'required|integer|exists:works,id',
                'workerID'    => 'required|integer|exists:workers,id',
                'workName'    => 'required|string|max:255',
                'workDate'    => 'required|date',
                'dateEnd'     => 'required|date|after_or_equal:workDate',
                'plotID'      => 'required|integer|exists:plots,id',
                'priority'    => 'required|string|in:Cao,Trung bình,Khẩn cấp,Thấp',
                'description' => 'nullable|string',
                'plantIDs'    => 'required|array|min:1',
                'plantIDs.*'  => 'integer|distinct|exists:plants,id',

                // type = ID loại công việc (1 = yêu cầu đề xuất vật tư)
                'type'        => 'required|integer|in:0,1',

                // Khai thác (nếu Work là "Khai thác")
                'code'        => 'nullable|string|max:255',
                'name'        => 'nullable|string|max:255',
                'warehouseID' => 'nullable|integer|exists:ware_houses,id',
                'createName'  => 'nullable|string|max:255',
                'createDate'  => 'nullable|date',
                'desc'        => 'nullable|string',
                'active'      => 'nullable|string',
                'materials'               => 'nullable|array',
                'materials.*.productID'   => 'nullable|integer|exists:products,id',
                'materials.*.quantity'    => 'nullable|numeric|min:0',
                'materials.*.unitID'      => 'nullable|integer|exists:unit_of_measures,id',

                // (Tuỳ chọn) Đề xuất gửi kèm (khi type = 1)
                'proposalName'                => 'nullable|string|max:255',
                'proposalDate'           => 'nullable|date',
                'approvalDate'          => 'nullable|date',
                'reason'          => 'nullable',
                'proposalProducts'            => 'nullable|array|min:1',
                'proposalProducts.*.productID' => 'required_with:proposalProducts|integer|exists:products,id',
                'proposalProducts.*.warehouseID' => 'nullable|integer|exists:ware_houses,id',
                'proposalProducts.*.unitID'   => 'nullable|integer|exists:unit_of_measures,id',
                'proposalProducts.*.quantity' => 'required_with:proposalProducts|numeric|min:0.000001',
                'proposalProducts.*.note'     => 'nullable|string',
            ], [], [
                'workID' => 'Mã công việc',
                'workerID' => 'Người thực hiện',
                'plantIDs' => 'Danh sách cây'
            ]);

            // --- Work tồn tại + cây thuộc đúng lô
            $work = Work::find($data['workID']);
            $invalidPlants = Plant::whereIn('id', $data['plantIDs'])->where('plotID', '!=', $data['plotID'])->count();
            if (!$work) {
                return response()->json(['status' => 'error', 'message' => 'Công việc không tồn tại.', 'data' => []], 404);
            }
            if ($invalidPlants > 0) {
                return response()->json(['status' => 'error', 'message' => 'Một hoặc nhiều cây không thuộc lô đã chọn.', 'data' => []], 422);
            }

            $requiresProposal = ((int)$data['type'] === 1);
            // --- auto code
            $prefix = '#' . Str::slug((string)$data['workID'], '_') . '_' . Str::slug((string)$data['workerID']);
            do {
                $randomCode = $prefix . random_int(100, 999);
            } while (GenTask::where('code', $randomCode)->exists());
            // --- Transaction
            [$task, $picking, $proposal, $proposalItems] = DB::transaction(function () use ($data, $randomCode, $work, $requiresProposal) {

                // 1) Tạo Task
                $task = GenTask::create([
                    'code'        => $randomCode,
                    'workID'      => $data['workID'],
                    'workName'    => $data['workName'],
                    'workerID'    => $data['workerID'],
                    'workDate'    => $data['workDate'],
                    'dateEnd'     => $data['dateEnd'],   // mutator endOfDay() sẽ xử lý
                    'plotID'      => $data['plotID'],
                    'type'        => (int)$data['type'],  // LƯU type (ID)
                    'priority'    => $data['priority'],
                    'description' => $data['description'] ?? null,
                    'workStatus'  => GenTask::STATUS_PENDING,
                ]);
                $task->plants()->sync($data['plantIDs']);
                // 2) Nếu Work là "Khai thác"
                $isHarvest = ($work->workType === 'Khai thác');
                $picking = null;
                if ($isHarvest) {
                    // if ($work->workType === 'Khai thác') {
                    $picking = Picking::create([
                        'taskID'      => $task->id,
                        'code'        => $data['code']        ?? null,
                        'name'        => $data['name']        ?? null,
                        'type'        => 'Khai thác',
                        'warehouseID' => $data['warehouseID'] ?? null,
                        'createName'  => $data['createName']  ?? (optional(Auth::user())->name),
                        'createDate'  => $data['createDate']  ?? Carbon::today()->toDateString(),
                        'desc'        => $data['desc']        ?? null,
                        'active'      => $data['active']      ?? 'Chưa hoàn thành',
                        'status'      => 'Hoạt động',
                    ]);
                    foreach (($data['materials'] ?? []) as $m) {
                        ProductPicking::create([
                            'pickingID' => $picking->id,
                            'productID' => $m['productID'] ?? null,
                            'quantity'  => isset($m['quantity']) ? (float)$m['quantity'] : 0,
                        ]);
                    }
                }
                // 3) Nếu type=1
                $proposal = null;
                $proposalItems = collect();
                if ($requiresProposal && !empty($data['proposalProducts'])) {
                    $proposal = TaskProductProposal::create([
                        'proposaName'  => $data['proposalName'] ?? ('DXVT-' . $task->code . '-' . now()->format('Ymd-His')),
                        'proposalDate' => $data['proposalDate'] ?? now()->toDateString(),
                        'approvalDate' => $data['proposalApprovalDate'] ?? ($data['approvalDate'] ?? null),
                        'reason'       => $data['proposalReason']       ?? ($data['reason'] ?? null),
                        'taskID'       => $task->id,
                        'treatmentID'  => null,
                        'status'       => 'Chờ duyệt',
                        'created_by'   => Auth::id(),
                    ]);
                    foreach ($data['proposalProducts'] as $it) {
                        $proposalItems->push(TaskProductProposalProduct::create([
                            'taskproposalID'   => $proposal->id,
                            'warehouseID'      => $it['warehouseID'] ?? null,
                            'productID'        => $it['productID'],
                            'materialQuantity' => $it['quantity'],
                            'unitID'           => $it['unitID'] ?? null,
                            'note'             => $it['note'] ?? null,
                            'status'           => 'Chờ duyệt',
                        ]));
                    }
                }
                ActionHistory::create([
                    'user_id'     => Auth::id(),
                    'action_type' => 'create',
                    'model_type'  => 'GenTask',
                    'details'     => "Tạo công việc: {$data['workName']} ({$randomCode})",
                ]);

                return [$task, $picking, $proposal, $proposalItems];
            });
            $task->load(['worker', 'plot.garden', 'plants']);
            return response()->json([
                'status'  => 'success',
                'message' => 'Tạo công việc thành công.',
                'data'    => [[
                    'task'                => $task,
                    'picking'             => $picking,
                    'proposal'            => $proposal,
                    'proposal_items'      => $proposal ? $proposalItems : null,
                    'proposal_required'   => $requiresProposal && !$proposal,
                    'proposal_create_url' => ($requiresProposal && !$proposal) ? url("/api/tasks/{$task->id}/proposals") : null,
                ]],
            ], 201);
        } catch (ValidationException $e) {
            return response()->json(['status' => 'error', 'message' => 'Dữ liệu không hợp lệ.', 'errors' => $e->errors(), 'data' => []], 422);
        } catch (Throwable $e) {
            report($e);
            return response()->json(['status' => 'error', 'message' => 'Có lỗi xảy ra khi tạo công việc.', 'data' => []], 500);
        }
    }
    public function detailG($id)
    {
        $all_gentask = GenTask::with([
            'work',
            'worker',
            'plot',
            'plants',
            'pickings.productPickings.product',          // vật tư khai thác + tên sản phẩm
            'taskProductProposals.proposalProducts.product', // đề xuất vật tư + tên sản phẩm
        ])->find($id);

        if (!$all_gentask) {
            return response()->json([
                'message' => 'Công việc không tồn tại.'
            ], 404);
        }
        $all_gentask->typeWork = $all_gentask->work ? $all_gentask->work->workName : null;
        $all_gentask->nameWorker = $all_gentask->worker ? $all_gentask->worker->name : null;
        return response()->json([
            'status' => 200,
            'data' => $all_gentask,
            'message' => 'Chi tiết công việc.'
        ], 200);
    }
    public function approveG($id)
    {
        try {
            /** @var \App\Models\User $user */
            $user = Auth::user();
            $t    = GenTask::findOrFail($id);

            // Chỉ tổ trưởng / admin mới được xác nhận từ "Chờ xác nhận"
            if ($t->workStatus === GenTask::STATUS_PENDING_CONFIRM) {
                if (!$user->hasAnyRole(['Admin', 'Tổ Trưởng'])) {
                    return response()->json([
                        'status'  => 'error',
                        'message' => 'Bạn không có quyền xác nhận hoàn thành công việc.',
                    ], 403);
                }

                $t->completed_at = now();
                $t->confirmed_by = $user->id;
                $t->confirmed_at = now();
                $deadlineAt = $t->dateEnd ? Carbon::parse($t->dateEnd)->endOfDay() : null;
                $t->workStatus = ($deadlineAt && $t->completed_at->gt($deadlineAt))
                    ? GenTask::STATUS_DONE_LATE
                    : GenTask::STATUS_DONE;
                $action = ($t->workStatus === GenTask::STATUS_DONE_LATE)
                    ? "đã được xác nhận hoàn thành (Trễ)"
                    : "đã được xác nhận hoàn thành";

            } elseif (in_array($t->workStatus, [GenTask::STATUS_DONE, GenTask::STATUS_DONE_LATE], true)) {
                // Reset về Đang chờ (chỉ Admin/Tổ trưởng)
                if (!$user->hasAnyRole(['Admin', 'Tổ Trưởng'])) {
                    return response()->json([
                        'status'  => 'error',
                        'message' => 'Bạn không có quyền thực hiện thao tác này.',
                    ], 403);
                }
                $t->workStatus   = GenTask::STATUS_PENDING;
                $t->completed_at = null;
                $t->confirmed_by = null;
                $t->confirmed_at = null;
                $action = "đã chuyển về trạng thái 'Đang chờ'";

            } else {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'Trạng thái hiện tại không thể xác nhận qua endpoint này. Dùng toggleStatus để cập nhật.',
                ], 422);
            }

            $t->save();

            ActionHistory::create([
                'user_id'     => Auth::id(),
                'action_type' => 'status_update',
                'model_type'  => 'GenTask',
                'details'     => "API approve: Công việc '{$t->workName}' {$action}.",
            ]);

            return response()->json([
                'status'  => 'success',
                'message' => 'Cập nhật trạng thái thành công.',
                'data'    => [
                    'id'           => $t->id,
                    'workStatus'   => $t->workStatus,
                    'completed_at' => $t->completed_at,
                    'confirmed_by' => $t->confirmed_by,
                    'confirmed_at' => $t->confirmed_at,
                ],
            ]);
        } catch (Throwable $e) {
            return response()->json(['status' => 'error', 'message' => 'Có lỗi xảy ra: ' . $e->getMessage()], 500);
        }
    }

    public function workps()
    {
        $all_workps = TaskProductProposal::with('task', 'creator')->orderBy('id', 'desc')->get();
        if ($all_workps->isNotEmpty()) {

            return response()->json([
                'data' => $all_workps->map(function ($worker) {
                    // $worker->dutyName = $worker->task->dutyName;
                    $worker->creatorName = $worker->creator->name;
                    return $worker;
                }),
                'status' => 200,
                'message' => 'Danh sách đề xuất vật tư.',
            ]);
        }
        return response()->json([
            'success' => false,
            'data' => 'Không tìm thấy dữ liệu.',
        ]);
    }
    public function storeWkps(Request $request)
    {
        try {
            $validated = $request->validate([
                'proposaName'   => 'required|string|max:255',
                'proposalDate'  => 'nullable|date',
                'approvalDate'  => 'nullable|date',
                'taskID'        => 'required|integer|exists:gen_tasks,id',
                'treatmentID'   => 'nullable|integer',
                'status'        => 'nullable|string',
                'reason'        => 'nullable|string',
                'items'               => 'required|array|min:1',
                'items.*.warehouseID' => 'required|integer|exists:ware_houses,id',
                'items.*.productID'   => 'required|integer|exists:products,id',
                'items.*.unitID'      => 'required|integer|exists:unit_of_measures,id',
                'items.*.quantity'    => 'required|numeric|min:0.000001',
                'items.*.note'        => 'nullable|string',
            ]);

            // Kiểm tra tồn kho trước khi lưu
            foreach ($validated['items'] as $i => $it) {
                $exists = InventoryStock::where('warehouseID', $it['warehouseID'])
                    ->where('productID',   $it['productID'])
                    ->where('unitID',      $it['unitID'])
                    ->exists();
                if (!$exists) {
                    return response()->json(['status' => 'error', 'message' => "Dòng " . ($i + 1) . ": Vật tư/Đơn vị không tồn tại trong kho đã chọn."], 422);
                }
            }

            $proposal = DB::transaction(function () use ($validated) {
                $proposal = TaskProductProposal::create([
                    'proposaName'  => $validated['proposaName'],
                    'proposalDate' => $validated['proposalDate'] ?? now()->toDateString(),
                    'approvalDate' => $validated['approvalDate'] ?? null,
                    'taskID'       => $validated['taskID'],
                    'treatmentID'  => $validated['treatmentID'] ?? null,
                    'status'       => $validated['status'] ?? 'Chờ duyệt',
                    'created_by'   => Auth::id(),
                    'reason'       => $validated['reason'] ?? null,
                ]);

                foreach ($validated['items'] as $it) {
                    TaskProductProposalProduct::create([
                        'taskproposalID'    => $proposal->id,
                        'warehouseID'       => $it['warehouseID'],
                        'productID'         => $it['productID'],
                        'materialQuantity'  => $it['quantity'],
                        'unitID'            => $it['unitID'],
                        'note'              => $it['note'] ?? null,
                        'status'            => 'Chờ duyệt',
                    ]);
                }

                ActionHistory::create([
                    'user_id'     => Auth::id(),
                    'action_type' => 'create',
                    'model_type'  => 'TaskProductProposal',
                    'details'     => "API: Đã tạo đề xuất: " . $proposal->proposaName,
                ]);
                return $proposal;
            });

            return response()->json(['status' => 'success', 'message' => 'Tạo đề xuất thành công.', 'data' => $proposal->load('proposalProducts')], 201);
        } catch (ValidationException $e) {
            return response()->json(['status' => 'error', 'errors' => $e->errors()], 422);
        } catch (Throwable $e) {
            report($e);
            return response()->json(['status' => 'error', 'message' => 'Có lỗi xảy ra: ' . $e->getMessage()], 500);
        }
    }
    public function updateWkps(Request $request, $id)
    {
        try {
            $proposal = TaskProductProposal::find($id);
            if (!$proposal) {
                return response()->json(['status' => 'error', 'message' => 'Đề xuất không tồn tại.'], 404);
            }

            $validated = $request->validate([
                'proposaName'  => 'required|string|max:255',
                'proposalDate' => 'nullable|date',
                'approvalDate' => 'nullable|date',
                'taskID'       => 'nullable|integer',
                'treatmentID'  => 'nullable|integer',
                'status'       => 'nullable|string',
                'reason'       => 'nullable|string',
                'items'               => 'required|array|min:1',
                'items.*.id'          => 'nullable|integer',
                'items.*.productID'   => 'required|integer|exists:products,id',
                'items.*.warehouseID' => 'required|integer|exists:ware_houses,id',
                'items.*.unitID'      => 'required|integer|exists:unit_of_measures,id',
                'items.*.quantity'    => 'required|numeric|min:0.000001',
                'items.*.note'        => 'nullable|string',
            ]);

            // Kiểm tra trùng tên
            if (TaskProductProposal::where('proposaName', $validated['proposaName'])->where('id', '!=', $id)->exists()) {
                return response()->json(['status' => 'error', 'message' => 'Tên đề xuất đã tồn tại.'], 422);
            }

            // Kiểm tra tồn kho
            foreach ($validated['items'] as $i => $it) {
                if (!InventoryStock::where('warehouseID', $it['warehouseID'])->where('productID', $it['productID'])->where('unitID', $it['unitID'])->exists()) {
                    return response()->json(['status' => 'error', 'message' => "Dòng " . ($i + 1) . ": Đơn vị không tồn tại trong kho."], 422);
                }
            }

            DB::transaction(function () use ($validated, $proposal) {
                $proposal->update([
                    'proposaName'  => $validated['proposaName'],
                    'proposalDate' => $validated['proposalDate'] ?? $proposal->proposalDate,
                    'approvalDate' => $validated['approvalDate'] ?? $proposal->approvalDate,
                    'taskID'       => $validated['taskID'] ?? $proposal->taskID,
                    'treatmentID'  => $validated['treatmentID'] ?? $proposal->treatmentID,
                    'status'       => $validated['status'] ?? $proposal->status,
                    'reason'       => $validated['reason'] ?? $proposal->reason,
                ]);

                $oldIDs = $proposal->proposalProducts()->pluck('id')->toArray();
                $newIDs = [];

                foreach ($validated['items'] as $it) {
                    $payload = [
                        'taskproposalID'   => $proposal->id,
                        'productID'        => $it['productID'],
                        'warehouseID'      => $it['warehouseID'],
                        'unitID'           => $it['unitID'],
                        'materialQuantity' => $it['quantity'],
                        'note'             => $it['note'] ?? null,
                    ];
                    if (!empty($it['id'])) {
                        $item = TaskProductProposalProduct::where('id', $it['id'])->where('taskproposalID', $proposal->id)->first();
                        if ($item) {
                            $item->update($payload);
                            $newIDs[] = $item->id;
                        }
                    } else {
                        $newItem = TaskProductProposalProduct::create($payload);
                        $newIDs[] = $newItem->id;
                    }
                }
                $toDelete = array_diff($oldIDs, $newIDs);
                if (!empty($toDelete)) {
                    TaskProductProposalProduct::whereIn('id', $toDelete)->delete();
                }

                ActionHistory::create([
                    'user_id'     => Auth::id(),
                    'action_type' => 'update',
                    'model_type'  => 'TaskProductProposal',
                    'details'     => "API: Đã cập nhật đề xuất: " . $proposal->proposaName,
                ]);
            });

            return response()->json(['status' => 'success', 'message' => 'Cập nhật đề xuất thành công.', 'data' => $proposal->load('proposalProducts')]);
        } catch (ValidationException $e) {
            return response()->json(['status' => 'error', 'errors' => $e->errors()], 422);
        } catch (Throwable $e) {
            return response()->json(['status' => 'error', 'message' => 'Có lỗi xảy ra: ' . $e->getMessage()], 500);
        }
    }
    public function destroyWkps($id)
    {
        try {
            $proposal = TaskProductProposal::find($id);
            if (!$proposal) return response()->json(['status' => 'error', 'message' => 'Đề xuất không tồn tại.'], 404);

            $name = $proposal->proposaName;
            $proposal->delete();

            ActionHistory::create([
                'user_id'     => Auth::id(),
                'action_type' => 'delete',
                'model_type'  => 'TaskProductProposal',
                'details'     => "API: Đã xóa đề xuất: $name",
            ]);

            return response()->json(['status' => 'success', 'message' => 'Xóa đề xuất thành công.']);
        } catch (Throwable $e) {
            return response()->json(['status' => 'error', 'message' => 'Có lỗi xảy ra: ' . $e->getMessage()], 500);
        }
    }
    public function toggleStatusWkps($id)
    {
        try {
            return DB::transaction(function () use ($id) {
                $proposal = TaskProductProposal::lockForUpdate()->find($id);
                if (!$proposal) {
                    return response()->json(['success' => false, 'message' => 'Phiếu không tồn tại.'], 404);
                }
                if ($proposal->status === 'Duyệt') {
                    return response()->json(['success' => false, 'message' => 'Phiếu đã được duyệt trước đó.'], 422);
                }

                $items = TaskProductProposalProduct::where('taskproposalID', $proposal->id)->get();
                $errors = [];
                // Check stock
                foreach ($items as $it) {
                    $stock = InventoryStock::where('warehouseID', $it->warehouseID)
                        ->where('productID', $it->productID)
                        ->where('unitID', $it->unitID)
                        ->lockForUpdate()->first();
                    if (!$stock || $stock->quantity < $it->materialQuantity) {
                        $errors[] = "Sản phẩm {$it->productID} thiếu tồn (Yêu cầu: {$it->materialQuantity}, Hiện có: " . ($stock ? $stock->quantity : 0) . ")";
                    }
                }

                if (!empty($errors)) return response()->json(['success' => false, 'message' => 'Tồn kho không đủ.', 'errors' => $errors], 422);

                // Deduct stock
                foreach ($items as $it) {
                    $stock = InventoryStock::where('warehouseID', $it->warehouseID)
                        ->where('productID', $it->productID)
                        ->where('unitID', $it->unitID)
                        ->lockForUpdate()->first();
                    $stock->decrement('quantity', $it->materialQuantity);
                    $it->update(['status' => 'Duyệt']);
                }

                $proposal->update(['status' => 'Duyệt', 'approvalDate' => now()]);

                ActionHistory::create([
                    'user_id' => Auth::id(),
                    'action_type' => 'status_update',
                    'model_type' => 'TaskProductProposal',
                    'details' => "Đã duyệt đề xuất #{$proposal->id} và trừ tồn kho vật tư.",
                ]);

                return response()->json(['success' => true, 'message' => 'Duyệt và trừ tồn kho thành công.', 'status' => 'Duyệt']);
            });
        } catch (Throwable $e) {
            return response()->json(['success' => false, 'message' => 'Có lỗi xảy ra: ' . $e->getMessage()], 500);
        }
    }
    public function detailW($id)
    {
        $all_workps = TaskProductProposal::with('task', 'creator')->find($id);

        if (!$all_workps) {
            return response()->json([
                'message' => 'Đề xuất vật tư không tồn tại.'
            ], 404);
        }
        $all_workps->creatorName = $all_workps->creator ? $all_workps->creator->name : null;
        return response()->json([
            'status' => 200,
            'data' => $all_workps,
            'message' => 'Chi tiết đề xuất vật tư.'
        ], 200);
    }

    public function update(Request $request, $id)
    {
        try {
            $task = GenTask::with(['pickings.productPickings'])->find($id);
            if (!$task) {
                return response()->json(['status' => 'error', 'message' => 'Công việc không tồn tại.'], 404);
            }

            $data = $request->validate([
                'workID'      => 'required|integer|exists:works,id',
                'workerID'    => 'required|integer|exists:workers,id',
                'workName'    => 'required|string|max:255',
                'workDate'    => 'required|date',
                'dateEnd'     => 'required|date|after_or_equal:workDate',
                'plotID'      => 'required|integer|exists:plots,id',
                'type'        => 'required|integer|in:0,1',
                'priority'    => 'required|string|in:Cao,Trung bình,Khẩn cấp,Thấp',
                'description' => 'nullable|string',
                'plantIDs'    => 'required|array|min:1',
                'plantIDs.*'  => 'integer|distinct|exists:plants,id',
                'workStatus'  => 'nullable|string',

                'pickings'                         => 'sometimes|array',
                'pickings.*.warehouseID'           => 'sometimes|exists:ware_houses,id',
                'pickings.*.createDate'            => 'sometimes|date',
                'pickings.*.desc'                  => 'sometimes|nullable|string',
                'pickings.*.type'                  => 'sometimes|string',
                'pickings.*.materials'             => 'sometimes|array',
                'pickings.*.materials.*.id'        => 'sometimes|integer|exists:product_pickings,id',
                'pickings.*.materials.*.productID' => 'sometimes|exists:products,id',
                'pickings.*.materials.*.quantity'  => 'sometimes|numeric|min:0',
            ]);

            $invalidPlants = Plant::whereIn('id', $data['plantIDs'])->where('plotID', '!=', $data['plotID'])->count();
            if ($invalidPlants > 0) {
                return response()->json(['status' => 'error', 'message' => 'Một hoặc nhiều cây không thuộc lô đã chọn.'], 422);
            }

            DB::transaction(function () use ($data, $task) {
                // Nếu đổi loại công việc hoặc người làm -> sinh code mới
                if ($task->workID != $data['workID'] || $task->workerID != $data['workerID']) {
                    $prefix = '#' . Str::slug((string)$data['workID'], '_') . '_' . Str::slug((string)$data['workerID']);
                    do {
                        $randomCode = $prefix . random_int(100, 999);
                    } while (GenTask::where('code', $randomCode)->exists());
                    $task->code = $randomCode;
                }

                $task->update([
                    'workID'      => $data['workID'],
                    'workName'    => $data['workName'],
                    'workerID'    => $data['workerID'],
                    'workDate'    => $data['workDate'],
                    'dateEnd'     => $data['dateEnd'],
                    'plotID'      => $data['plotID'],
                    'type'        => $data['type'],
                    'priority'    => $data['priority'],
                    'description' => $data['description'] ?? null,
                    'workStatus'  => $data['workStatus'] ?? $task->workStatus,
                ]);

                $task->plants()->sync($data['plantIDs']);

                // Xử lý Pickings (Sản lượng)
                if (!empty($data['pickings']) && is_array($data['pickings'])) {
                    $existingPickings = $task->pickings->keyBy('id');
                    foreach ($data['pickings'] as $pickingId => $pData) {
                        $p = $existingPickings->get($pickingId);
                        if ($p) {
                            $p->update(array_intersect_key($pData, array_flip(['warehouseID', 'createDate', 'desc', 'type'])));
                            if (!empty($pData['materials']) && is_array($pData['materials'])) {
                                $ppMap = $p->productPickings->keyBy('id');
                                foreach ($pData['materials'] as $mRow) {
                                    $mId = $mRow['id'] ?? null;
                                    if ($mId && $ppMap->has($mId)) {
                                        $ppMap->get($mId)->update(array_intersect_key($mRow, array_flip(['productID', 'quantity'])));
                                    } else {
                                        if (!empty($mRow['productID']) && isset($mRow['quantity'])) {
                                            $p->productPickings()->create([
                                                'productID' => $mRow['productID'],
                                                'quantity'  => $mRow['quantity'],
                                            ]);
                                        }
                                    }
                                }
                            }
                        }
                    }
                }

                ActionHistory::create([
                    'user_id'     => Auth::id(),
                    'action_type' => 'update',
                    'model_type'  => 'GenTask',
                    'details'     => "Cập nhật công việc: {$task->workName} ({$task->code})",
                ]);
            });

            return response()->json([
                'status' => 'success',
                'message' => 'Cập nhật công việc thành công.',
                'data' => $task->load('plants', 'pickings.productPickings')
            ]);
        } catch (ValidationException $e) {
            return response()->json(['status' => 'error', 'errors' => $e->errors()], 422);
        } catch (Throwable $e) {
            report($e);
            return response()->json(['status' => 'error', 'message' => 'Có lỗi xảy ra: ' . $e->getMessage()], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $task = GenTask::find($id);
            if (!$task) {
                return response()->json(['status' => 'error', 'message' => 'Công việc không tồn tại.'], 404);
            }

            $name = $task->workName;
            $code = $task->code;
            $task->delete();

            ActionHistory::create([
                'user_id'     => Auth::id(),
                'action_type' => 'delete',
                'model_type'  => 'GenTask',
                'details'     => "Xóa công việc: $name ($code)",
            ]);

            return response()->json(['status' => 'success', 'message' => 'Xóa công việc thành công.']);
        } catch (Throwable $e) {
            return response()->json(['status' => 'error', 'message' => 'Có lỗi xảy ra: ' . $e->getMessage()], 500);
        }
    }

    public function toggleStatus(Request $request)
    {
        try {
            $request->validate(['id' => 'required|integer|exists:gen_tasks,id']);

            /** @var \App\Models\User $user */
            $user = Auth::user();
            $t    = GenTask::findOrFail($request->id);

            switch ($t->workStatus) {

                // Bước 1: Đang chờ → Đang làm (worker nhận việc)
                case GenTask::STATUS_PENDING:
                    $t->workStatus = GenTask::STATUS_IN_PROGRESS;
                    $action  = "bắt đầu thực hiện (Đang làm)";
                    $message = 'Đã nhận việc, trạng thái chuyển sang Đang làm.';
                    break;

                // Bước 2: Đang làm → Chờ xác nhận (worker báo xong)
                case GenTask::STATUS_IN_PROGRESS:
                    $t->workStatus = GenTask::STATUS_PENDING_CONFIRM;
                    $action  = "báo hoàn thành, chờ tổ trưởng xác nhận";
                    $message = 'Đã báo hoàn thành, chờ tổ trưởng xác nhận.';
                    break;

                // Bước 3: Chờ xác nhận → Hoàn thành (chỉ tổ trưởng/admin)
                case GenTask::STATUS_PENDING_CONFIRM:
                    if (!$user->hasAnyRole(['Admin', 'Tổ Trưởng'])) {
                        return response()->json([
                            'status'  => 'error',
                            'message' => 'Bạn không có quyền xác nhận hoàn thành công việc.',
                        ], 403);
                    }
                    $t->completed_at = now();
                    $t->confirmed_by = $user->id;
                    $t->confirmed_at = now();
                    $deadlineAt = $t->dateEnd ? Carbon::parse($t->dateEnd)->endOfDay() : null;
                    $t->workStatus = ($deadlineAt && $t->completed_at->gt($deadlineAt))
                        ? GenTask::STATUS_DONE_LATE
                        : GenTask::STATUS_DONE;
                    $action  = ($t->workStatus === GenTask::STATUS_DONE_LATE)
                        ? "được xác nhận hoàn thành (Trễ)"
                        : "được xác nhận hoàn thành";
                    $message = 'Xác nhận hoàn thành thành công.';
                    break;

                // Bước 4: Hoàn thành / Trễ → Đang chờ (reset, chỉ admin/tổ trưởng)
                case GenTask::STATUS_DONE:
                case GenTask::STATUS_DONE_LATE:
                    if (!$user->hasAnyRole(['Admin', 'Tổ Trưởng'])) {
                        return response()->json([
                            'status'  => 'error',
                            'message' => 'Bạn không có quyền thực hiện thao tác này.',
                        ], 403);
                    }
                    $t->workStatus   = GenTask::STATUS_PENDING;
                    $t->completed_at = null;
                    $t->confirmed_by = null;
                    $t->confirmed_at = null;
                    $action  = "đã chuyển về trạng thái 'Đang chờ'";
                    $message = 'Đã đặt lại trạng thái về Đang chờ.';
                    break;

                default:
                    return response()->json([
                        'status'  => 'error',
                        'message' => 'Trạng thái không hợp lệ.',
                    ], 422);
            }

            $t->save();

            ActionHistory::create([
                'user_id'     => Auth::id(),
                'action_type' => 'status_update',
                'model_type'  => 'GenTask',
                'details'     => "API: Công việc '{$t->workName}' {$action}.",
            ]);

            return response()->json([
                'status'  => 'success',
                'message' => $message,
                'data'    => [
                    'id'           => $t->id,
                    'workStatus'   => $t->workStatus,
                    'completed_at' => $t->completed_at,
                    'confirmed_by' => $t->confirmed_by,
                    'confirmed_at' => $t->confirmed_at,
                ],
            ]);
        } catch (Throwable $e) {
            return response()->json(['status' => 'error', 'message' => 'Có lỗi xảy ra: ' . $e->getMessage()], 500);
        }
    }

    public function evaluate()
    {
        $all_comments = Evaluate::with(['worker.genTasks' => function ($query) {
            $query->selectRaw('workerID, 
                            count(*) as countWork, 
                            sum(case when workStatus = "Hoàn thành" then 1 else 0 end) as countComplete, 
                            sum(case when workStatus = "Hoàn thành" and dateEnd >= now() then 1 else 0 end) as countOnTime, 
                            sum(case when workStatus = "Hoàn thành" and dateEnd < now() then 1 else 0 end) as countLate')
                ->groupBy('workerID');
        }])
            ->orderBy('id', 'desc')
            ->get();

        foreach ($all_comments as $comment) {
            $worker = $comment->worker;
            $worker->countWork = $worker->genTasks->first()->countWork ?? 0;
            $worker->countComplete = $worker->genTasks->first()->countComplete ?? 0;
            $worker->countOnTime = $worker->genTasks->first()->countOnTime ?? 0;
            $worker->countLate = $worker->genTasks->first()->countLate ?? 0;
        }

        return response()->json([
            'status' => 200,
            'data' => $all_comments,
            'message' => 'Danh sách đánh giá.'
        ], 200);
    }
}

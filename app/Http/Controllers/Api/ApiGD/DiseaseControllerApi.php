<?php

namespace App\Http\Controllers\Api\ApiGD;

use App\Http\Controllers\Controller;
use App\Models\ActionHistory;
use App\Models\DiseasePlant;
use App\Models\Duty;
use App\Models\Evaluate;
use App\Models\FallentPlant;
use App\Models\GenTask;
use App\Models\MaterialProposal;
use App\Models\MaterialProposalItem;
use App\Models\TaskProductProposal;
use App\Models\Team;
use App\Models\TreatmentSessions;
use App\Models\Work;
use App\Models\Worker;
use App\Services\InventoryService;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DiseaseControllerApi extends Controller
{
    public function diseaseT()
    {
        $all_disT = DiseasePlant::all();
        if ($all_disT->isNotEmpty()) {

            return response()->json([
                'data' => $all_disT,
                'status' => 200,
                'message' => 'Danh sách loại bệnh.',
            ]);
        }
        return response()->json([
            'success' => false,
            'data' => 'Không tìm thấy dữ liệu.',
        ]);
    }
    public function diseasePlants()
    {
        $all_dis = DiseasePlant::with('disease', 'plant', 'worker')->get();
        if ($all_dis->isNotEmpty()) {

            return response()->json([
                'data' => $all_dis,
                'status' => 200,
                'message' => 'Danh sách phiếu cây bệnh.',
            ]);
        }
        return response()->json([
            'success' => false,
            'data' => 'Không tìm thấy dữ liệu.',
        ]);
    }
    public function storeDiseasePlants(Request $request)
    {
        try {
            $validated = $request->validate([
                'code'          => 'required|string|max:255',
                'name'          => 'required|string|max:255',
                'plantID'       => 'required|integer|exists:plants,id',
                'diseaseID'     => 'required|integer|exists:diseases,id',
                'workerID'      => 'required|integer|exists:workers,id',
                'detectionDate' => 'required|date',
                'symptoms'      => 'nullable|string',
                'cause'         => 'nullable|string',
                'status'        => 'nullable|string',
            ]);

            $diseasePlant = DiseasePlant::create([
                'code'          => $validated['code'],
                'name'          => $validated['name'],
                'plantID'       => $validated['plantID'],
                'diseaseID'     => $validated['diseaseID'],
                'detectionDate' => $validated['detectionDate'],
                'symptoms'      => $validated['symptoms'] ?? '',
                'cause'         => $validated['cause'] ?? '',
                'workerID'      => $validated['workerID'],
                'status'        => $validated['status'] ?? 'Hoạt động',
            ]);

            return response()->json([
                'status'  => 201,
                'data'    => $diseasePlant,
                'message' => 'Tạo phiếu cây bệnh thành công.',
            ], 201);
        } catch (\Throwable $e) {
            return response()->json(['status' => 'error', 'message' => 'Có lỗi xảy ra: ' . $e->getMessage()], 500);
        }
    }
    public function detailD($id)
    {
        $all_dis = DiseasePlant::with('disease', 'plant', 'worker')->find($id);

        if (!$all_dis) {
            return response()->json([
                'message' => 'Phiếu cây bệnh không tồn tại.'
            ], 404);
        }
        // $all_dis->typeWork = $all_dis->work ? $all_dis->work->workName : null;
        // $all_dis->nameWorker = $all_dis->worker ? $all_dis->worker->name : null;
        return response()->json([
            'status' => 200,
            'data' => $all_dis,
            'message' => 'Chi tiết phiếu cây bệnh.'
        ], 200);
    }
    public function treatmentslips()
    {
        $treatmentslips = TreatmentSessions::with('diseasePlant', 'assignedWorker', 'treatmentSteps')->whereHas('diseasePlant')->get();
        if ($treatmentslips->isNotEmpty()) {

            return response()->json([
                'data' => $treatmentslips,
                'status' => 200,
                'message' => 'Danh sách phiếu trị.',
            ]);
        }
        return response()->json([
            'success' => false,
            'data' => 'Không tìm thấy dữ liệu.',
        ]);
    }
    public function storeTreatmentslips(Request $request)
    {
        try {
            $validated = $request->validate([
                'diseasePlantID' => 'required|exists:disease_plants,id',
                'sessionStart'   => 'required|date',
                'sessionEnd'     => 'nullable|date',
                'assigned_to'    => 'required|exists:workers,id',
                'priority'       => 'required|string',
                'results'        => 'nullable|string',
                'steps'                     => 'required|array|min:1',
                'steps.*.productID'         => 'required|exists:products,id',
                'steps.*.dose'              => 'required|string',
                'steps.*.execution_date'    => 'required|date',
                'steps.*.instructions'      => 'required|string',
            ]);

            $session = DB::transaction(function () use ($validated) {
                $session = TreatmentSessions::create([
                    'diseasePlantID' => $validated['diseasePlantID'],
                    'sessionStart'   => $validated['sessionStart'],
                    'sessionEnd'     => $validated['sessionEnd'],
                    'assigned_to'    => $validated['assigned_to'],
                    'priority'       => $validated['priority'],
                    'results'        => $validated['results'] ?? null,
                ]);

                foreach ($validated['steps'] as $step) {
                    $session->treatmentSteps()->create($step);
                }
                return $session;
            });

            return response()->json([
                'status'  => 201,
                'data' => $session,
                'message' => 'Tạo phiếu điều trị mới thành công.',
            ], 201);
        } catch (\Throwable $e) {
            return response()->json(['status' => 'error', 'message' => 'Có lỗi xảy ra: ' . $e->getMessage()], 500);
        }
    }

    public function updateTreatmentslips(Request $request, $id)
    {
        try {
            $session = TreatmentSessions::find($id);
            if (!$session) {
                return response()->json(['status' => 'error', 'message' => 'Phiếu điều trị không tồn tại.'], 404);
            }

            $validated = $request->validate([
                'sessionStart'   => 'required|date',
                'sessionEnd'     => 'nullable|date',
                'assigned_to'    => 'required|exists:workers,id',
                'priority'       => 'required|string',
                'results'        => 'nullable|string',
                'steps'                     => 'nullable|array', // Để nullable để linh hoạt
                'steps.*.id'                => 'nullable|exists:treatment_steps,id',
                'steps.*.productID'         => 'required|exists:products,id',
                'steps.*.dose'              => 'required|string',
                'steps.*.execution_date'    => 'required|date',
                'steps.*.instructions'      => 'required|string',
            ]);

            DB::transaction(function () use ($validated, $session, $request) {
                $session->update([
                    'sessionStart' => $validated['sessionStart'],
                    'sessionEnd'   => $validated['sessionEnd'],
                    'assigned_to'  => $validated['assigned_to'],
                    'priority'     => $validated['priority'],
                    'results'      => $validated['results'] ?? null,
                ]);

                // Chỉ xử lý đồng bộ steps nếu trong Request có gửi key 'steps'
                if ($request->has('steps')) {
                    $existingStepIds = $session->treatmentSteps()->pluck('id')->toArray();
                    $submittedStepIds = [];
                    $steps = $validated['steps'] ?? [];

                    foreach ($steps as $step) {
                        if (!empty($step['id'])) {
                            $session->treatmentSteps()->where('id', $step['id'])->update($step);
                            $submittedStepIds[] = $step['id'];
                        } else {
                            $newStep = $session->treatmentSteps()->create($step);
                            $submittedStepIds[] = $newStep->id;
                        }
                    }

                    $toDelete = array_diff($existingStepIds, $submittedStepIds);
                    if (!empty($toDelete)) {
                        $session->treatmentSteps()->whereIn('id', $toDelete)->delete();
                    }
                }
            });

            return response()->json([
                'status'  => 200,
                'data' => $session->load('treatmentSteps'),
                'message' => 'Cập nhật phiếu điều trị thành công.',
            ]);
        } catch (\Throwable $e) {
            return response()->json(['status' => 'error', 'message' => 'Có lỗi xảy ra: ' . $e->getMessage()], 500);
        }
    }

    public function deleteTreatmentslips($id)
    {
        try {
            $session = TreatmentSessions::find($id);
            if (!$session) {
                return response()->json(['status' => 'error', 'message' => 'Phiếu điều trị không tồn tại.'], 404);
            }

            $session->delete();

            return response()->json([
                'status'  => 200,
                'message' => 'Xóa phiếu điều trị thành công.',
            ]);
        } catch (\Throwable $e) {
            return response()->json(['status' => 'error', 'message' => 'Có lỗi xảy ra: ' . $e->getMessage()], 500);
        }
    }
    public function detailT($id)
    {
        $treatmentslips = TreatmentSessions::with('diseasePlant', 'assignedWorker', 'treatmentSteps')->find($id);

        if (!$treatmentslips) {
            return response()->json([
                'message' => 'Phiếu trị không tồn tại.'
            ], 404);
        }
        // $all_dis->typeWork = $all_dis->work ? $all_dis->work->workName : null;
        // $all_dis->nameWorker = $all_dis->worker ? $all_dis->worker->name : null;
        return response()->json([
            'status' => 200,
            'data' => $treatmentslips,
            'message' => 'Chi tiết phiếu trị.'
        ], 200);
    }
    public function materialproposals()
    {
        $all_materialproposals = MaterialProposal::with(['creator', 'items.product'])->orderBy('id', 'desc')->get();

        if ($all_materialproposals->isNotEmpty()) {
            $data = $all_materialproposals->map(function ($proposal) {
                return [
                    'id' => $proposal->id,
                    'proposaName' => $proposal->proposaName,
                    'proposalDate' => $proposal->proposalDate,
                    'approvalDate' => $proposal->approvalDate,
                    'status' => $proposal->status,
                    'creator' => $proposal->creator,
                    'items' => $proposal->items->map(function ($item) {
                        return [
                            'id' => $item->id,
                            'materialQuantity' => $item->materialQuantity,
                            'unitID' => $item->unit->name,
                            'note' => $item->note,
                            'status' => $item->status,
                            'productName' => $item->product ? $item->product->name : null,
                        ];
                    }),
                ];
            });

            return response()->json([
                'data' => $data,
                'status' => 200,
                'message' => 'Danh sách cây gãy đổ.',
            ]);
        }

        return response()->json([
            'success' => false,
            'data' => 'Không tìm thấy dữ liệu.',
        ]);
    }
    public function storeMaterialproposals(Request $request)
    {
        try {
            $validated = $request->validate([
                'proposaName'    => 'required|string|max:255',
                'proposalDate'   => 'nullable|date',
                'approvalDate'   => 'nullable|date',
                'diseaseplantID' => 'nullable|integer|exists:disease_plants,id',
                'status'         => 'nullable|string',
                'reason'         => 'nullable|string',
                'items'               => 'required|array|min:1',
                'items.*.productID'   => 'required|integer|exists:products,id',
                'items.*.warehouseID' => 'required|integer|exists:ware_houses,id',
                'items.*.unitID'      => 'required|integer|exists:unit_of_measures,id',
                'items.*.quantity'    => 'required|numeric|min:0.000001',
                'items.*.note'        => 'nullable|string',
            ]);

            foreach ($validated['items'] as $i => $it) {
                $exists = \App\Models\InventoryStock::where('warehouseID', $it['warehouseID'])
                    ->where('productID',   $it['productID'])
                    ->where('unitID',      $it['unitID'])
                    ->exists();
                if (!$exists) {
                    return response()->json(['status' => 'error', 'message' => "Dòng " . ($i + 1) . ": Đơn vị không tồn tại trong kho."], 422);
                }
            }

            $proposal = DB::transaction(function () use ($validated) {
                $proposal = MaterialProposal::create([
                    'proposaName'   => $validated['proposaName'],
                    'proposalDate'  => $validated['proposalDate'] ?? now(),
                    'approvalDate'  => $validated['approvalDate'] ?? null,
                    'diseaseplantID' => $validated['diseaseplantID'] ?? null,
                    'status'        => $validated['status'] ?? 'Chờ duyệt',
                    'created_by'    => Auth::id(),
                    'reason'        => $validated['reason'] ?? null,
                ]);

                foreach ($validated['items'] as $item) {
                    MaterialProposalItem::create([
                        'material_proposal_id' => $proposal->id,
                        'warehouseID'          => $item['warehouseID'],
                        'productID'            => $item['productID'],
                        'materialQuantity'     => $item['quantity'],
                        'unitID'               => $item['unitID'],
                        'note'                 => $item['note'] ?? null,
                        'status'               => 'Chờ duyệt',
                    ]);
                }
                return $proposal;
            });

            return response()->json([
                'status'  => 201,
                'data' => $proposal,
                'message' => 'Tạo đề xuất vật tư (CB) thành công.',
            ], 201);
        } catch (\Throwable $e) {
            return response()->json(['status' => 'error', 'message' => 'Có lỗi xảy ra: ' . $e->getMessage()], 500);
        }
    }
    public function updateMaterialproposals(Request $request, $id)
    {
        try {
            $proposal = MaterialProposal::find($id);
            if (!$proposal) {
                return response()->json(['status' => 'error', 'message' => 'Đề xuất không tồn tại.'], 404);
            }

            $validated = $request->validate([
                'proposaName'    => 'required|string|max:255',
                'proposalDate'   => 'nullable|date',
                'approvalDate'   => 'nullable|date',
                'diseaseplantID' => 'nullable|integer|exists:disease_plants,id',
                'status'         => 'nullable|string',
                'reason'         => 'nullable|string',
                'items'               => 'required|array|min:1',
                'items.*.id'          => 'nullable|integer|exists:material_proposal_items,id',
                'items.*.productID'   => 'required|integer|exists:products,id',
                'items.*.warehouseID' => 'required|integer|exists:ware_houses,id',
                'items.*.unitID'      => 'required|integer|exists:unit_of_measures,id',
                'items.*.quantity'    => 'required|numeric|min:0.000001',
                'items.*.note'        => 'nullable|string',
            ]);

            // Kiểm tra trùng tên đề xuất khác
            if (MaterialProposal::where('proposaName', $validated['proposaName'])->where('id', '!=', $id)->exists()) {
                return response()->json(['status' => 'error', 'message' => 'Tên đề xuất đã tồn tại.'], 422);
            }

            DB::transaction(function () use ($validated, $proposal) {
                $proposal->update([
                    'proposaName'    => $validated['proposaName'],
                    'proposalDate'   => $validated['proposalDate'] ?? $proposal->proposalDate,
                    'approvalDate'   => $validated['approvalDate'] ?? $proposal->approvalDate,
                    'diseaseplantID' => $validated['diseaseplantID'] ?? $proposal->diseaseplantID,
                    'status'         => $validated['status'] ?? $proposal->status,
                    'reason'         => $validated['reason'] ?? $proposal->reason,
                ]);

                $oldIDs = $proposal->items()->pluck('id')->toArray();
                $newIDs = [];

                foreach ($validated['items'] as $item) {
                    $payload = [
                        'material_proposal_id' => $proposal->id,
                        'productID'            => $item['productID'],
                        'warehouseID'          => $item['warehouseID'],
                        'unitID'               => $item['unitID'],
                        'materialQuantity'     => $item['quantity'],
                        'note'                 => $item['note'] ?? null,
                    ];
                    if (!empty($item['id'])) {
                        $existingItem = MaterialProposalItem::where('id', $item['id'])->where('material_proposal_id', $proposal->id)->first();
                        if ($existingItem) {
                            $existingItem->update($payload);
                            $newIDs[] = $existingItem->id;
                        }
                    } else {
                        $newItem = MaterialProposalItem::create($payload);
                        $newIDs[] = $newItem->id;
                    }
                }

                $toDelete = array_diff($oldIDs, $newIDs);
                if (!empty($toDelete)) {
                    MaterialProposalItem::whereIn('id', $toDelete)->delete();
                }
            });

            return response()->json([
                'status'  => 200,
                'data' => $proposal,
                'message' => 'Cập nhật đề xuất vật tư (CB) thành công.',
            ]);
        } catch (\Throwable $e) {
            return response()->json(['status' => 'error', 'message' => 'Có lỗi xảy ra: ' . $e->getMessage()], 500);
        }
    }
    public function deleteMaterialproposals($id)
    {
        try {
            $proposal = MaterialProposal::find($id);
            if (!$proposal) {
                return response()->json(['status' => 'error', 'message' => 'Đề xuất không tồn tại.'], 404);
            }

            $proposal->delete();

            return response()->json([
                'status'  => 200,
                'message' => 'Xóa đề xuất thành công.',
            ]);
        } catch (\Throwable $e) {
            return response()->json(['status' => 'error', 'message' => 'Có lỗi xảy ra: ' . $e->getMessage()], 500);
        }
    }
    public function approveMaterialproposals(Request $request, $id, InventoryService $inventoryService)
    {
        try {
            return DB::transaction(function () use ($id, $inventoryService) {
                /** @var \App\Models\MaterialProposal $proposal */
                $proposal = MaterialProposal::lockForUpdate()->find($id);
 
                if (!$proposal) {
                    return response()->json(['success' => false, 'message' => 'Phiếu đề xuất không tồn tại.'], 404);
                }
 
                if ($proposal->status === 'Duyệt') {
                    return response()->json(['success' => false, 'message' => 'Phiếu đề xuất này đã được duyệt trước đó.'], 422);
                }
 
                $items = MaterialProposalItem::where('material_proposal_id', $proposal->id)->get();
                if ($items->isEmpty()) {
                    return response()->json(['success' => false, 'message' => 'Phiếu đề xuất không có vật tư nào.'], 422);
                }
 
                // Duyệt và trừ tồn kho
                foreach ($items as $it) {
                    $inventoryService->record('export', [
                        'productID'   => $it->productID,
                        'warehouseID' => $it->warehouseID,
                        'unitID'      => $it->unitID,
                        'quantity'    => $it->materialQuantity,
                        'reference'   => $proposal,
                        'code'        => $proposal->proposaName,
                        'note'        => "Duyệt đề xuất vật tư (CB) #{$proposal->id} (API)",
                        'date'        => now(),
                    ]);
 
                    $it->status = 'Duyệt';
                    $it->save();
                }
 
                $proposal->status = 'Duyệt';
                $proposal->approvalDate = now();
                $proposal->save();
 
                ActionHistory::create([
                    'user_id' => Auth::id(),
                    'action_type' => 'status_update',
                    'model_type' => 'MaterialProposal',
                    'details' => "Đã duyệt đề xuất vật tư (CB) API #{$proposal->id} ({$proposal->proposaName}).",
                ]);
 
                return response()->json([
                    'success' => true,
                    'status' => $proposal->status,
                    'message' => 'Đã duyệt và trừ tồn kho thành công (API).'
                ], 200);
            });
        } catch (\InvalidArgumentException $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        } catch (\Throwable $e) {
            return response()->json(['status' => 'error', 'message' => 'Có lỗi xảy ra: ' . $e->getMessage()], 500);
        }
    }
    public function detailM($id)
    {
        $materialproposals = MaterialProposal::with(['creator', 'items.product'])->find($id);

        if (!$materialproposals) {
            return response()->json([
                'message' => 'Phiếu trị không tồn tại.'
            ], 404);
        }

        $materialproposals->items = $materialproposals->items->map(function ($item) {
            return [
                'id' => $item->id,
                'materialQuantity' => $item->materialQuantity,
                'unitID' => $item->unitID,
                'note' => $item->note,
                'status' => $item->status,
                'productName' => $item->product ? $item->product->name : null,
                'unitName' => $item->unit ? $item->unit->name : null,
            ];
        });

        return response()->json([
            'status' => 200,
            'data' => $materialproposals,
            'message' => 'Chi tiết đề xuất vật tư (CB).'
        ], 200);
    }

    public function fallentplants()
    {
        $fallentplants = FallentPlant::with(['plant.plot', 'worker'])->orderBy('id', 'desc')->get();

        if ($fallentplants->isNotEmpty()) {
            $data = $fallentplants->map(function ($item) {
                return [
                    'id'               => $item->id,
                    'detectionDate'    => $item->detectionDate,
                    'cause'            => $item->cause,
                    'specificLocation' => $item->specificLocation,
                    'reportStatus'     => $item->reportStatus,
                    'treeCondition'    => $item->treeCondition,
                    'status'           => $item->status,
                    'plantCode'        => $item->plant ? $item->plant->plantCode : null,
                    'plotName'         => ($item->plant && $item->plant->plot) ? $item->plant->plot->plotName : null,
                    'workerName'       => $item->worker ? $item->worker->name : null,
                ];
            });

            return response()->json([
                'status'  => 200,
                'data'    => $data,
                'message' => 'Danh sách cây gãy đổ.',
            ], 200);
        }

        return response()->json([
            'status'  => 404,
            'success' => false,
            'message' => 'Không tìm thấy dữ liệu.',
        ], 404);
    }
    public function storeFallentplants(Request $request)
    {
        try {
            $validated = $request->validate([
                'detectionDate'    => 'required|date',
                'plantID'          => 'required|integer|exists:plants,id',
                'specificLocation' => 'required|string|max:255',
                'cause'            => 'nullable|string',
                'treeCondition'    => 'nullable|string',
                'reportStatus'     => 'nullable|string',
                'workerID'         => 'required|integer|exists:workers,id',
                'status'           => 'nullable|string',
            ]);

            $fallent = FallentPlant::create([
                'detectionDate'    => $validated['detectionDate'],
                'cause'            => $validated['cause'] ?? '',
                'plantID'          => $validated['plantID'],
                'specificLocation' => $validated['specificLocation'],
                'reportStatus'     => $validated['reportStatus'] ?? 'Chưa xử lý',
                'treeCondition'    => $validated['treeCondition'] ?? '',
                'workerID'         => $validated['workerID'],
                'status'           => $validated['status'] ?? 'Hoạt động',
            ]);

            ActionHistory::create([
                'user_id'     => Auth::id(),
                'action_type' => 'create',
                'model_type'  => 'FallentPlant',
                'details'     => "Đã ghi nhận cây ngã API: Mã cây #" . optional($fallent->plant)->plantCode . ", Ngày: " . $fallent->detectionDate,
            ]);

            return response()->json([
                'status'  => 201,
                'data'    => $fallent,
                'message' => 'Ghi nhận cây ngã thành công.',
            ], 201);
        } catch (\Throwable $e) {
            return response()->json(['status' => 'error', 'message' => 'Lỗi khi tạo phiếu: ' . $e->getMessage()], 500);
        }
    }
    public function fallentplantsD($id)
    {
        $item = FallentPlant::with(['plant.plot', 'worker', 'plant.variety'])->find($id);

        if ($item) {
            $data = [
                'id'               => $item->id,
                'detectionDate'    => $item->detectionDate,
                'cause'            => $item->cause,
                'specificLocation' => $item->specificLocation,
                'reportStatus'     => $item->reportStatus,
                'treeCondition'    => $item->treeCondition,
                'status'           => $item->status,
                'plantCode'        => $item->plant ? $item->plant->plantCode : null,
                'varietyName'      => ($item->plant && $item->plant->variety) ? $item->plant->variety->varietyName : null,
                'year'             => $item->plant ? $item->plant->year : null,
                'plotName'         => ($item->plant && $item->plant->plot) ? $item->plant->plot->plotName : null,
                'workerName'       => $item->worker ? $item->worker->name : null,
            ];

            return response()->json([
                'status'  => 200,
                'data'    => $data,
                'message' => 'Chi tiết cây gãy đổ.',
            ], 200);
        }

        return response()->json([
            'status'  => 404,
            'success' => false,
            'message' => 'Không tìm thấy chi tiết dữ liệu.',
        ], 404);
    }
}

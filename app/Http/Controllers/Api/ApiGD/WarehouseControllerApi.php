<?php

namespace App\Http\Controllers\Api\ApiGD;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Decompose;
use App\Models\InventoryStock;
use App\Models\Invoice;
use App\Models\Picking;
use App\Models\Product;
use App\Models\ProductPicking;
use App\Models\ProductDecompose;
use App\Models\UnitOfMeasure;
use App\Models\WareHouseGD;
use App\Models\ActionHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Services\InventoryService;

class WarehouseControllerApi extends Controller
{
    public function warehouses()
    {
        $all_ware = WareHouseGD::all();
        if ($all_ware->isNotEmpty()) {

            return response()->json([
                'data' => $all_ware,
                'status' => 200,
                'message' => 'Danh sách kho.',
            ]);
        }
        return response()->json([
            'success' => false,
            'data' => 'Không tìm thấy dữ liệu.',
        ]);
    }
    public function categories()
    {
        $categories = Category::with('warehouse')->orderBy('id', 'desc')->get();
        if ($categories->isNotEmpty()) {

            return response()->json([
                'data' => $categories,
                'status' => 200,
                'message' => 'Danh sách vật tư.',
            ]);
        }
        return response()->json([
            'success' => false,
            'data' => 'Không tìm thấy dữ liệu.',
        ]);
    }
    public function units()
    {
        $categories = UnitOfMeasure::all();
        if ($categories->isNotEmpty()) {

            return response()->json([
                'data' => $categories,
                'status' => 200,
                'message' => 'Danh sách đơn vị vật tư.',
            ]);
        }
        return response()->json([
            'success' => false,
            'data' => 'Không tìm thấy dữ liệu.',
        ]);
    }
    public function products()
    {
        $products = Product::with(['unit', 'category'])
            ->orderBy('id', 'desc')
            ->get();

        if ($products->isNotEmpty()) {
            return response()->json([
                'status' => 200,
                'message' => 'Lấy danh sách vật tư thành công.',
                'data' => $products,
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Không tìm sách vật tư nào.',
            'data' => [],
        ]);
    }
    public function pwarehouses()
    {
        $all_pwarehouses = Picking::with('productPickings.product', 'warehouse')->orderBy('id', 'desc')->get();

        if ($all_pwarehouses->isNotEmpty()) {
            return response()->json([
                'data' => $all_pwarehouses,
                'status' => 200,
                'message' => 'Danh sách phiếu kho.',
            ]);
        }

        return response()->json([
            'success' => false,
            'data' => 'Không tìm thấy dữ liệu.',
        ]);
    }
    public function detailPw($id)
    {
        $pwarehouses = Picking::with('productPickings.product', 'warehouse')->find($id);

        if (!$pwarehouses) {
            return response()->json([
                'message' => 'Phiếu kho không tồn tại.'
            ], 404);
        }
        // $pwarehouses->items = $pwarehouses->items->map(function ($item) {
        //     return [
        //         'id' => $item->id,
        //         'materialQuantity' => $item->materialQuantity,
        //         'unitID' => $item->unitID,
        //         'note' => $item->note,
        //         'status' => $item->status,
        //         'productName' => $item->product ? $item->product->name : null,
        //         'unitName' => $item->unit ? $item->unit->name : null,
        //     ];
        // });
        return response()->json([
            'status' => 200,
            'data' => $pwarehouses,
            'message' => 'Chi tiết phiếu kho.'
        ], 200);
    }
    public function storePwarehouse(Request $request)
    {
        try {
            $data = $request->validate([
                'code' => 'required|unique:pickings,code',
                'name' => 'required|string|max:255',
                'type' => 'required|string',
                'warehouseID' => 'required|exists:ware_houses,id',
                'createName' => 'required|string',
                'createDate' => 'required|date',
                'desc' => 'nullable|string',
                'materials' => 'required|array|min:1',
                'materials.*.productID' => 'required|exists:products,id',
                'materials.*.quantity' => 'required|numeric|min:0.000001',
            ]);

            DB::transaction(function () use ($data, $request) {
                $picking = Picking::create([
                    'code' => $data['code'],
                    'name' => $data['name'],
                    'type' => $data['type'],
                    'warehouseID' => $data['warehouseID'],
                    'createName' => $data['createName'],
                    'createDate' => $data['createDate'],
                    'desc' => $data['desc'] ?? null,
                    'active' => $request->active ?? 'Chưa hoàn thành',
                    'status' => $request->status ?? 'Hoạt động',
                    'created_by' => Auth::id(),
                ]);

                foreach ($data['materials'] as $material) {
                    ProductPicking::create([
                        'pickingID' => $picking->id,
                        'productID' => $material['productID'],
                        'quantity' => $material['quantity'],
                    ]);
                }

                ActionHistory::create([
                    'user_id' => Auth::id(),
                    'action_type' => 'create',
                    'model_type' => 'Picking',
                    'details' => "Đã tạo phiếu kho API: " . $data['name'] . " với mã: " . $data['code'],
                ]);
            });

            return response()->json([
                'status'  => 201,
                'message' => 'Tạo phiếu kho thành công.',
            ], 201);
        } catch (\Throwable $e) {
            return response()->json(['status' => 'error', 'message' => 'Lỗi khi tạo phiếu: ' . $e->getMessage()], 500);
        }
    }
    public function updatePwarehouse(Request $request, $id)
    {
        try {
            $picking = Picking::find($id);
            if (!$picking) {
                return response()->json(['status' => 'error', 'message' => 'Phiếu kho không tồn tại.'], 404);
            }

            if ($picking->active === 'Hoàn thành') {
                return response()->json(['status' => 'error', 'message' => 'Không thể sửa phiếu đã hoàn thành.'], 422);
            }

            $data = $request->validate([
                'code' => 'required|unique:pickings,code,' . $id,
                'name' => 'required|string|max:255',
                'type' => 'required|string',
                'warehouseID' => 'required|exists:ware_houses,id',
                'createName' => 'required|string',
                'createDate' => 'required|date',
                'desc' => 'nullable|string',
                'materials' => 'required|array|min:1',
                'materials.*.productID' => 'required|exists:products,id',
                'materials.*.quantity' => 'required|numeric|min:0.000001',
            ]);

            DB::transaction(function () use ($data, $picking) {
                $picking->update([
                    'code' => $data['code'],
                    'name' => $data['name'],
                    'type' => $data['type'],
                    'warehouseID' => $data['warehouseID'],
                    'createName' => $data['createName'],
                    'createDate' => $data['createDate'],
                    'desc' => $data['desc'] ?? null,
                ]);

                $currentProductIDs = [];
                foreach ($data['materials'] as $material) {
                    $currentProductIDs[] = $material['productID'];
                    ProductPicking::updateOrCreate(
                        ['pickingID' => $picking->id, 'productID' => $material['productID']],
                        ['quantity' => $material['quantity']]
                    );
                }

                ProductPicking::where('pickingID', $picking->id)
                    ->whereNotIn('productID', $currentProductIDs)
                    ->delete();

                ActionHistory::create([
                    'user_id' => Auth::id(),
                    'action_type' => 'update',
                    'model_type' => 'Picking',
                    'details' => "Đã cập nhật phiếu kho API: " . $data['name'] . " với mã: " . $data['code'],
                ]);
            });

            return response()->json([
                'status'  => 200,
                'message' => 'Cập nhật phiếu kho thành công.',
            ]);
        } catch (\Throwable $e) {
            return response()->json(['status' => 'error', 'message' => 'Lỗi khi cập nhật phiếu: ' . $e->getMessage()], 500);
        }
    }
    public function deletePwarehouse($id)
    {
        try {
            $picking = Picking::find($id);
            if (!$picking) {
                return response()->json(['status' => 'error', 'message' => 'Phiếu kho không tồn tại.'], 404);
            }

            if ($picking->active === 'Hoàn thành') {
                return response()->json(['status' => 'error', 'message' => 'Không thể xóa phiếu đã hoàn thành.'], 422);
            }

            DB::transaction(function () use ($picking) {
                $name = $picking->name;
                $code = $picking->code;
                $picking->delete();

                ActionHistory::create([
                    'user_id' => Auth::id(),
                    'action_type' => 'delete',
                    'model_type' => 'Picking',
                    'details' => "Đã xóa phiếu kho API: " . $name . " với mã: " . $code,
                ]);
            });

            return response()->json([
                'status'  => 200,
                'message' => 'Xóa phiếu kho thành công.',
            ]);
        } catch (\Throwable $e) {
            return response()->json(['status' => 'error', 'message' => 'Lỗi khi xóa phiếu: ' . $e->getMessage()], 500);
        }
    }
    public function approvePwarehouse($id, InventoryService $inventory)
    {
        try {
            $picking = Picking::with(['productPickings', 'warehouse'])->find($id);

            if (!$picking) {
                return response()->json([
                    'status' => 404,
                    'message' => 'Không tìm thấy phiếu kho.',
                ], 404);
            }

            if ($picking->status !== 'Hoạt động') {
                return response()->json([
                    'status' => 400,
                    'message' => 'Chỉ phiếu đang Hoạt động mới được phép thay đổi trạng thái.',
                ], 400);
            }

            if ($picking->active === 'Hoàn thành') {
                return response()->json([
                    'status' => 400,
                    'message' => 'Phiếu đã được duyệt trước đó. Không thể cập nhật tồn kho.',
                ], 400);
            }

            $typeMap = [
                'Nhập'      => 'import',
                'Xuất'      => 'export',
                'Khai thác' => 'import',
            ];
            $stdType = $typeMap[$picking->type] ?? null;
            if (!$stdType) {
                return response()->json([
                    'status' => 400,
                    'message' => 'Loại phiếu không hợp lệ.',
                ], 400);
            }

            $productionWarehouseId = 2;

            DB::beginTransaction();

            // 1) Nếu là Xuất
            if ($stdType === 'export') {
                $warehouseID = (int) $picking->warehouseID;
                $need = [];
                foreach ($picking->productPickings as $item) {
                    $need[$item->productID] = ($need[$item->productID] ?? 0) + (float)$item->quantity;
                }
                // lock trước khi check
                $stocks = InventoryStock::where('warehouseID', $warehouseID)
                    ->whereIn('productID', array_keys($need))
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('productID');

                foreach ($need as $pid => $qtyNeed) {
                    $available = (float)($stocks[$pid]->quantity ?? 0);
                    if ($available < $qtyNeed) {
                        DB::rollBack();
                        return response()->json([
                            'status' => 400,
                            'message' => "Không đủ tồn kho để xuất. Sản phẩm ID $pid còn $available, cần $qtyNeed.",
                        ], 400);
                    }
                }
            }

            // 2) Ghi giao dịch vào kho theo từng dòng chi tiết
            foreach ($picking->productPickings as $line) {
                $productID   = $line->productID;
                $quantity    = (float)$line->quantity;
                $warehouseID = (int)$picking->warehouseID;
                $unitID      = optional(Product::find($productID))->unitID;

                if ($picking->type === 'Khai thác') {
                    // Nhập vào kho sản xuất
                    $inventory->record('import', [
                        'productID'   => $productID,
                        'warehouseID' => (int)$productionWarehouseId,
                        'unitID'      => $unitID,
                        'quantity'    => $quantity,
                        'reference'   => $picking,
                        'code'        => $picking->code,
                        'note'        => "Khai thác API #{$picking->code}",
                        'date'        => $picking->createDate,
                    ]);
                    continue;
                }

                // Nhập / Xuất
                $inventory->record($stdType, [
                    'productID'   => $productID,
                    'warehouseID' => $warehouseID,
                    'unitID'      => $unitID,
                    'quantity'    => $quantity,
                    'reference'   => $picking,
                    'code'        => $picking->code,
                    'note'        => "Phiếu API {$picking->type} #{$picking->code}",
                    'date'        => $picking->createDate,
                ]);
            }

            // 3) Đổi trạng thái phiếu
            $picking->active = 'Hoàn thành';
            $picking->save();

            // 4) Ghi lịch sử hành động
            ActionHistory::create([
                'user_id' => Auth::id(),
                'action_type' => 'approve',
                'model_type' => 'Picking',
                'details' => "Đã duyệt phiếu kho API: " . $picking->name . " với mã: " . $picking->code,
            ]);

            DB::commit();

            return response()->json([
                'status' => 200,
                'message' => 'Duyệt phiếu kho thành công.',
                'data' => [
                    'active' => $picking->active,
                ]
            ]);

        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'status' => 500,
                'message' => 'Lỗi khi duyệt phiếu: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function decomposes()
    {
        $decomposes = Decompose::with(['items.unitDecompose', 'items.newProduct', 'items.productUnit', 'items.oldProduct', 'warehouse', 'user'])->get();

        if ($decomposes->isNotEmpty()) {
            $decomposes->map(function ($decompose) {
                $decompose->items = $decompose->items->map(function ($item) {
                    $item->productID = $item->oldProduct ? $item->oldProduct->name : null;
                    $item->productUnitID = $item->productUnit ? $item->productUnit->name : null;

                    $item->productDecomposeID = $item->newProduct ? $item->newProduct->name : null;
                    $item->unitDecomposeID = $item->unitDecompose ? $item->unitDecompose->name : null;
                    unset($item->newProduct);
                    unset($item->unitDecompose);
                    unset($item->oldProduct);
                    unset($item->productUnit);
                    return $item;
                });

                $decompose->warehouseID = $decompose->warehouse ? $decompose->warehouse->name : null;
                $decompose->userID = $decompose->user ? $decompose->user->name : null;

                unset($decompose->warehouse);
                unset($decompose->user);

                return $decompose;
            });

            return response()->json([
                'data' => $decomposes,
                'status' => 200,
                'message' => 'Danh sách phiếu phân rã.',
            ]);
        }
        return response()->json([
            'success' => false,
            'data' => 'Không tìm thấy dữ liệu.',
        ]);
    }
    public function storeDecompose(Request $request)
    {
        try {
            $data = $request->validate([
                'code'        => 'required|unique:decomposes,code',
                'name'        => 'required|string',
                'warehouseID' => 'required|exists:ware_houses,id',
                'userID'      => 'required|exists:users,id',
                'date'        => 'required|date',
                'desc'        => 'nullable|string',
                'materials'                        => 'required|array|min:1',
                'materials.*.oldStockID'           => 'required|exists:inventory_stocks,id',
                'materials.*.productID'            => 'required|exists:products,id',
                'materials.*.productUnitID'        => 'required|exists:unit_of_measures,id',
                'materials.*.quantityProduct'      => 'required|numeric|min:0.000001',
                'materials.*.productDecomposeID'   => 'required|exists:products,id',
                'materials.*.unitDecomposeID'      => 'required|exists:unit_of_measures,id',
                'materials.*.quantityDecompose'    => 'required|numeric|min:0.000001',
            ]);

            DB::transaction(function () use ($data) {
                $decompose = Decompose::create([
                    'code'        => $data['code'],
                    'name'        => $data['name'],
                    'warehouseID' => $data['warehouseID'],
                    'userID'      => $data['userID'],
                    'status'      => 'Hoạt động',
                    'date'        => $data['date'],
                    'desc'        => $data['desc'] ?? null,
                    'active'      => 'Chưa Duyệt',
                ]);

                foreach ($data['materials'] as $m) {
                    ProductDecompose::create([
                        'decomposeID'         => $decompose->id,
                        'oldStockID'          => $m['oldStockID'],
                        'productID'           => $m['productID'],
                        'productUnitID'       => $m['productUnitID'],
                        'quantityProduct'     => $m['quantityProduct'],
                        'productDecomposeID'  => $m['productDecomposeID'],
                        'unitDecomposeID'     => $m['unitDecomposeID'],
                        'quantityDecompose'   => $m['quantityDecompose'],
                    ]);
                }

                ActionHistory::create([
                    'user_id' => Auth::id(),
                    'action_type' => 'create',
                    'model_type' => 'Decompose',
                    'details' => "Đã tạo phiếu phân rã API: " . $data['name'] . " với mã: " . $data['code'],
                ]);
            });

            return response()->json([
                'status'  => 201,
                'message' => 'Tạo phiếu phân rã thành công.',
            ], 201);
        } catch (\Throwable $e) {
            return response()->json(['status' => 'error', 'message' => 'Lỗi khi tạo phiếu: ' . $e->getMessage()], 500);
        }
    }
    public function updateDecompose(Request $request, $id)
    {
        try {
            $decompose = Decompose::find($id);
            if (!$decompose) {
                return response()->json(['status' => 'error', 'message' => 'Phiếu phân rã không tồn tại.'], 404);
            }

            if ($decompose->active === 'Duyệt') {
                return response()->json(['status' => 'error', 'message' => 'Không thể sửa phiếu đã duyệt.'], 422);
            }

            $data = $request->validate([
                'code'        => 'required|unique:decomposes,code,' . $id,
                'name'        => 'required|string',
                'warehouseID' => 'required|exists:ware_houses,id',
                'userID'      => 'required|exists:users,id',
                'date'        => 'required|date',
                'desc'        => 'nullable|string',
                'materials'                        => 'required|array|min:1',
                'materials.*.oldStockID'            => 'required|exists:inventory_stocks,id',
                'materials.*.productID'             => 'required|exists:products,id',
                'materials.*.productUnitID'         => 'required|exists:unit_of_measures,id',
                'materials.*.quantityProduct'       => 'required|numeric|min:0.000001',
                'materials.*.productDecomposeID'    => 'required|exists:products,id',
                'materials.*.unitDecomposeID'       => 'required|exists:unit_of_measures,id',
                'materials.*.quantityDecompose'     => 'required|numeric|min:0.000001',
            ]);

            DB::transaction(function () use ($data, $decompose) {
                $decompose->update([
                    'code'        => $data['code'],
                    'name'        => $data['name'],
                    'warehouseID' => $data['warehouseID'],
                    'userID'      => $data['userID'],
                    'date'        => $data['date'],
                    'desc'        => $data['desc'] ?? null,
                ]);

                ProductDecompose::where('decomposeID', $decompose->id)->delete();
                foreach ($data['materials'] as $m) {
                    ProductDecompose::create([
                        'decomposeID'         => $decompose->id,
                        'oldStockID'          => $m['oldStockID'],
                        'productID'           => $m['productID'],
                        'productUnitID'       => $m['productUnitID'],
                        'quantityProduct'     => $m['quantityProduct'],
                        'productDecomposeID'  => $m['productDecomposeID'],
                        'unitDecomposeID'     => $m['unitDecomposeID'],
                        'quantityDecompose'   => $m['quantityDecompose'],
                    ]);
                }

                ActionHistory::create([
                    'user_id' => Auth::id(),
                    'action_type' => 'update',
                    'model_type' => 'Decompose',
                    'details' => "Đã cập nhật phiếu phân rã API: " . $data['name'] . " với mã: " . $data['code'],
                ]);
            });

            return response()->json([
                'status'  => 200,
                'message' => 'Cập nhật phiếu phân rã thành công.',
            ]);
        } catch (\Throwable $e) {
            return response()->json(['status' => 'error', 'message' => 'Lỗi khi cập nhật phiếu: ' . $e->getMessage()], 500);
        }
    }
    public function deleteDecompose($id)
    {
        try {
            $decompose = Decompose::find($id);
            if (!$decompose) {
                return response()->json(['status' => 'error', 'message' => 'Phiếu phân rã không tồn tại.'], 404);
            }

            if ($decompose->active === 'Duyệt') {
                return response()->json(['status' => 'error', 'message' => 'Không thể xóa phiếu đã duyệt.'], 422);
            }

            DB::transaction(function () use ($decompose) {
                $name = $decompose->name;
                $code = $decompose->code;
                $decompose->delete();

                ActionHistory::create([
                    'user_id' => Auth::id(),
                    'action_type' => 'delete',
                    'model_type' => 'Decompose',
                    'details' => "Đã xóa phiếu phân rã API: " . $name . " với mã: " . $code,
                ]);
            });

            return response()->json([
                'status'  => 200,
                'message' => 'Xóa phiếu phân rã thành công.',
            ]);
        } catch (\Throwable $e) {
            return response()->json(['status' => 'error', 'message' => 'Lỗi khi xóa phiếu: ' . $e->getMessage()], 500);
        }
    }
    public function approveDecompose($id)
    {
        try {
            $decompose = Decompose::with('items')->find($id);

            if (!$decompose) {
                return response()->json(['status' => 'error', 'message' => 'Không tìm thấy phiếu phân rã.'], 404);
            }

            if ($decompose->active === 'Duyệt') {
                return response()->json(['status' => 'error', 'message' => 'Phiếu đã duyệt trước đó.'], 422);
            }

            DB::beginTransaction();

            foreach ($decompose->items as $item) {
                if (
                    !$item->productID ||
                    !$item->productDecomposeID ||
                    !$item->unitDecomposeID ||
                    !$item->productUnitID ||
                    $item->quantityDecompose <= 0 ||
                    $item->quantityProduct <= 0
                ) {
                    throw new \Exception("Dữ liệu phân rã không hợp lệ cho vật tư ID: " . $item->productID);
                }

                if ($item->oldStockID) {
                    $stockOld = InventoryStock::find($item->oldStockID);
                } else {
                    $stockOld = InventoryStock::where('productID', $item->productID)
                        ->where('unitID', $item->productUnitID)
                        ->where('warehouseID', $decompose->warehouseID)
                        ->first();
                }

                if (!$stockOld || $stockOld->quantity < $item->quantityProduct) {
                    $msg = "Không đủ tồn kho vật tư gốc cho vật tư ID: " . $item->productID;
                    if ($stockOld) {
                        $msg .= " (Hiện có: " . (float)$stockOld->quantity . ")";
                    }
                    throw new \Exception($msg);
                }

                $stockOld->decrement('quantity', $item->quantityProduct);

                $stockNew = InventoryStock::firstOrCreate(
                    [
                        'productID' => $item->productDecomposeID,
                        'unitID' => $item->unitDecomposeID,
                        'warehouseID' => $decompose->warehouseID,
                        'status' => 'Hoạt động',
                    ],
                    ['quantity' => 0]
                );
                $stockNew->increment('quantity', $item->quantityDecompose);
            }

            $decompose->active = 'Duyệt';
            $decompose->save();

            DB::commit();

            ActionHistory::create([
                'user_id' => Auth::id(),
                'action_type' => 'approve',
                'model_type' => 'Decompose',
                'details' => "Đã duyệt và cập nhật tồn kho cho phiếu phân rã API: " . $decompose->name . " với mã: " . $decompose->code,
            ]);

            return response()->json([
                'status'  => 200,
                'message' => 'Phiếu đã duyệt và cập nhật tồn kho thành công.',
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json(['status' => 'error', 'message' => 'Lỗi khi duyệt: ' . $e->getMessage()], 500);
        }
    }
    public function detailD($id)
    {
        $decomposes = Decompose::with(['items.unitDecompose', 'items.newProduct', 'items.productUnit', 'items.oldProduct', 'warehouse', 'user'])->find($id);

        if (!$decomposes) {
            return response()->json([
                'message' => 'Phiếu phân rã không tồn tại.'
            ], 404);
        }

        $decomposes->warehouseID = $decomposes->warehouse ? $decomposes->warehouse->name : null;
        $decomposes->userID = $decomposes->user ? $decomposes->user->name : null;

        unset($decomposes->warehouse);
        unset($decomposes->user);

        $decomposes->items = $decomposes->items->map(function ($item) {
            $item->productID = $item->oldProduct ? $item->oldProduct->name : null;
            $item->productUnitID = $item->productUnit ? $item->productUnit->name : null;

            $item->productDecomposeID = $item->newProduct ? $item->newProduct->name : null;
            $item->unitDecomposeID = $item->unitDecompose ? $item->unitDecompose->name : null;
            unset($item->newProduct);
            unset($item->unitDecompose);
            unset($item->oldProduct);
            unset($item->productUnit);
            return $item;
        });
        return response()->json([
            'status' => 200,
            'data' => $decomposes,
            'message' => 'Chi tiết phiếu phân rã.'
        ], 200);
    }

    public function outputs()
    {
        $all_outputs = Invoice::with('invoice_products.product', 'invoice_products.warehouse', 'invoice_products.unit')
            ->get();

        if ($all_outputs->isNotEmpty()) {
            $all_outputs->map(function ($outputs) {
                $outputs->invoice_products = $outputs->invoice_products->map(function ($item) {
                    $item->productName = $item->product ? $item->product->name : null;
                    $item->warehouseName = $item->warehouse ? $item->warehouse->name : null;
                    $item->unitName = $item->unit ? $item->unit->name : null;

                    unset($item->product);
                    unset($item->warehouse);
                    unset($item->unit);

                    return $item;
                });

                return $outputs;
            });

            return response()->json([
                'data' => $all_outputs,
                'status' => 200,
                'message' => 'Danh sách phiếu thu mua.',
            ]);
        }

        return response()->json([
            'success' => false,
            'data' => 'Không tìm thấy dữ liệu.',
        ]);
    }

    public function detailO($id)
    {
        $Invoice = Invoice::with('invoice_products.product', 'invoice_products.warehouse', 'invoice_products.unit')
            ->find($id);

        if (!$Invoice) {
            return response()->json([
                'message' => 'Phiếu thu mua không tồn tại.'
            ], 404);
        }

        $Invoice->invoice_products = $Invoice->invoice_products->map(function ($item) {
            $item->productID = $item->product ? $item->product->name : null;
            $item->warehouseID = $item->warehouse ? $item->warehouse->name : null;
            $item->unitID = $item->unit ? $item->unit->name : null;

            unset($item->product);
            unset($item->warehouse);
            unset($item->unit);

            return $item;
        });

        return response()->json([
            'status' => 200,
            'data' => $Invoice,
            'message' => 'Chi tiết phiếu thu mua.'
        ], 200);
    }

    public function inventorystocks()
    {
        $all_stock = InventoryStock::with('warehouse', 'product', 'unit')
            ->orderBy('id', 'desc')
            ->get();

        if ($all_stock->isNotEmpty()) {
            $all_stock->map(function ($stock) {
                $stock->warehouseID = $stock->warehouse ? ['id' => $stock->warehouse->id, 'name' => $stock->warehouse->name] : null;
                $stock->productID = $stock->product ? ['id' => $stock->product->id, 'name' => $stock->product->name] : null;
                $stock->unitID = $stock->unit ? ['id' => $stock->unit->id, 'name' => $stock->unit->name] : null;

                unset($stock->warehouse);
                unset($stock->product);
                unset($stock->unit);

                return $stock;
            });

            return response()->json([
                'data' => $all_stock,
                'status' => 200,
                'message' => 'Danh sách tồn kho.',
            ]);
        }

        // Nếu không có dữ liệu
        return response()->json([
            'success' => false,
            'data' => 'Không tìm thấy dữ liệu.',
        ]);
    }
}

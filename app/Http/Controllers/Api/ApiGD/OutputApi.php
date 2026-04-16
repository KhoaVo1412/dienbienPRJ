<?php

namespace App\Http\Controllers\Api\ApiGD;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\InvoiceProduct;
use App\Models\WareHouse;
use App\Models\UnitOfMeasure;
use App\Models\ActionHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OutputApi extends Controller
{
    private function ok($data = [], string $message = 'OK', array $meta = [], int $code = 200)
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data'    => is_array($data) && array_is_list($data) ? $data : [$data],
            'meta'    => $meta,
        ], $code);
    }

    private function fail(array $errors, string $message = 'Validation failed', int $code = 422)
    {
        return response()->json([
            'success' => false,
            'message' => $message,
            'errors'  => $errors,
            'data'    => [],
        ], $code);
    }

    private function mapInvoice(Invoice $invoice): array
    {
        return [
            'id'        => $invoice->id,
            'code'      => $invoice->code,
            'name'      => $invoice->name,
            'type'      => $invoice->type,
            'status'    => $invoice->status,
            'supplier'  => $invoice->supplier,
            'createdbyy' => $invoice->createdbyy,
            'date'      => $invoice->date,
            'desc'      => $invoice->desc,
            'items'     => $invoice->invoice_products->map(function ($it) {
                return [
                    'id'          => $it->id,
                    'warehouseID' => $it->warehouseID,
                    'productID'   => $it->productID,
                    'unitID'      => $it->unitID,
                    'quantity'    => (float)$it->quantity,
                    'quality'     => $it->quality,
                    'slice'       => (int)($it->slice ?? 0),
                    'price'       => (float)($it->price ?? 0),
                    'status'      => $it->status,
                ];
            })->values()->all(),
        ];
    }

    /**
     * GET /api/outputs
     * Query: page, per_page, status, date_from, date_to, q (tìm theo code/name)
     */
    public function index(Request $request)
    {
        $perPage = (int)($request->integer('per_page') ?: 15);

        $q = Invoice::query()
            ->with('invoice_products');
        // ->where('type', $request->get('type', 'Xuất kho'));

        if ($request->filled('status')) {
            $q->where('status', $request->string('status'));
        }
        if ($request->filled('date_from')) {
            $q->whereDate('date', '>=', $request->date('date_from'));
        }
        if ($request->filled('date_to')) {
            $q->whereDate('date', '<=', $request->date('date_to'));
        }
        if ($request->filled('q')) {
            $keyword = $request->string('q');
            $q->where(function ($qq) use ($keyword) {
                $qq->where('code', 'like', "%{$keyword}%")
                    ->orWhere('name', 'like', "%{$keyword}%");
            });
        }

        $paginator = $q->latest('date')->paginate($perPage);

        $data = $paginator->getCollection()->map(fn($i) => $this->mapInvoice($i))->values()->all();

        return $this->ok(
            $data,
            'Danh sách phiếu sản lượng',
            [
                'current_page' => $paginator->currentPage(),
                'per_page'     => $paginator->perPage(),
                'total'        => $paginator->total(),
                'last_page'    => $paginator->lastPage(),
            ]
        );
    }

    /**
     * GET /api/outputs/meta?warehouse_id=2
     * Trả về: productsGrouped, warehouses (theo id), units
     */
    public function meta(Request $request)
    {
        $warehouseId = (int)$request->get('warehouse_id', 2);
        $pairs = InvoiceProduct::query()
            ->where('warehouseID', $warehouseId)
            ->with(['product:id,name', 'unit:id,name'])
            ->select('productID', 'unitID')
            ->distinct()
            ->get();

        $productsGrouped = $pairs->groupBy('productID')->map(function ($rows) {
            $first = $rows->first();
            return [
                'id'    => $first->productID,
                'name'  => optional($first->product)->name ?? ('SP#' . $first->productID),
                'units' => $rows->map(function ($r) {
                    return [
                        'id'   => $r->unitID,
                        'name' => optional($r->unit)->name ?? ('ĐV#' . $r->unitID),
                    ];
                })->unique('id')->values()->all(),
            ];
        })->values()->all();

        $warehouses = WareHouse::select('id', 'name')->where('id', $warehouseId)->get();
        $units = UnitOfMeasure::select('id', 'name')->get();

        return $this->ok(
            [
                ['productsGrouped' => $productsGrouped, 'warehouses' => $warehouses, 'units' => $units]
            ],
            'Meta outputs'
        );
    }

    /**
     * POST /api/outputs
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'code'        => 'nullable|string|max:100',
            'name'        => 'required|string|max:255',
            'supplier'    => 'nullable|string|max:255',
            'createdbyy'  => 'nullable|string|max:255',
            'date'        => 'required|date',
            'type'        => 'nullable|string|max:50',
            'desc'        => 'nullable|string',

            'invoice_products'              => 'required|array|min:1',
            'invoice_products.*.warehouseID' => 'required|integer|exists:ware_houses,id',
            'invoice_products.*.productID'  => 'required|integer|exists:products,id',
            'invoice_products.*.quantity'   => 'required|numeric|min:0',
            'invoice_products.*.unitID'     => 'nullable|integer|exists:unit_of_measures,id',
            'invoice_products.*.quality'    => 'nullable|string|max:255',
            'invoice_products.*.slice'      => 'nullable|integer|min:0',
            'invoice_products.*.price'      => 'nullable|numeric|min:0',
        ]);

        return DB::transaction(function () use ($validated) {
            // Unique name (nếu là business rule của bạn)
            if (Invoice::where('name', $validated['name'])->exists()) {
                return $this->fail(['name' => ['Tên phiếu này đã tồn tại!']], 'Validation failed');
            }

            // Xác định code cuối cùng
            if (!empty($validated['code'])) {
                if (Invoice::where('code', $validated['code'])->exists()) {
                    return $this->fail(['code' => ['Mã phiếu này đã tồn tại!']], 'Validation failed');
                }
                $finalCode = $validated['code'];
            } else {
                $nameSlug = Str::slug($validated['name'], '_');
                $prefix = '#' . $nameSlug . '_';
                do {
                    $candidate = $prefix . rand(100, 999);
                } while (Invoice::where('code', $candidate)->exists());
                $finalCode = $candidate;
            }

            $invoice = Invoice::create([
                'code'       => $finalCode,
                'name'       => $validated['name'],
                'supplier'   => $validated['supplier'] ?? null,
                'createdbyy' => $validated['createdbyy'] ?? null,
                'date'       => $validated['date'],
                'desc'       => $validated['desc'] ?? null,
                'type'       => $validated['type'] ?? 'Xuất kho', // app "outputs"
                'status'     => 'Chờ duyệt',
            ]);

            foreach ($validated['invoice_products'] as $p) {
                $invoice->invoice_products()->create([
                    'warehouseID' => $p['warehouseID'],
                    'productID'   => $p['productID'],
                    'quantity'    => $p['quantity'],
                    'unitID'      => $p['unitID'] ?? null,
                    'quality'     => $p['quality'] ?? null,
                    'slice'       => $p['slice'] ?? 0,
                    'price'       => $p['price'] ?? 0,
                    'status'      => 'Chờ duyệt',
                ]);
            }

            ActionHistory::create([
                'user_id'    => Auth::id(),
                'action_type' => 'create',
                'model_type' => 'Invoice',
                'details'    => "Đã tạo phiếu: {$invoice->name} với mã: {$invoice->code}",
            ]);

            return $this->ok($this->mapInvoice($invoice->fresh('invoice_products')), 'Tạo phiếu thành công.', [], 201);
        });
    }

    /**
     * GET /api/outputs/{id}
     */
    public function show($id)
    {
        $invoice = Invoice::with('invoice_products')->findOrFail($id);
        return $this->ok($this->mapInvoice($invoice), 'Chi tiết phiếu');
    }

    /**
     * PUT /api/outputs/{id}
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'code'        => 'nullable|string|max:100',
            'name'        => 'required|string|max:255',
            'desc'        => 'nullable|string',
            'supplier'    => 'nullable|string|max:255',
            'status'      => 'nullable|string|max:50',
            'date'        => 'required|date',
            'type'        => 'nullable|string|max:50',

            'invoice_products'                => 'required|array|min:1',
            'invoice_products.*.warehouseID'  => 'required|integer|exists:ware_houses,id',
            'invoice_products.*.productID'    => 'required|integer|exists:products,id',
            'invoice_products.*.quantity'     => 'required|numeric|min:0',
            'invoice_products.*.unitID'       => 'nullable|integer|exists:unit_of_measures,id',
            'invoice_products.*.quality'      => 'nullable|string|max:255',
            'invoice_products.*.slice'        => 'nullable|integer|min:0',
            'invoice_products.*.price'        => 'nullable|numeric|min:0',
        ]);

        return DB::transaction(function () use ($validated, $id) {
            $invoice = Invoice::with('invoice_products')->lockForUpdate()->findOrFail($id);

            if (!empty($validated['code']) && $validated['code'] !== $invoice->code) {
                if (Invoice::where('code', $validated['code'])->where('id', '!=', $invoice->id)->exists()) {
                    return $this->fail(['code' => ['Mã phiếu này đã tồn tại!']]);
                }
            }
            if (Invoice::where('name', $validated['name'])->where('id', '!=', $invoice->id)->exists()) {
                return $this->fail(['name' => ['Tên phiếu này đã tồn tại!']]);
            }

            $invoice->update([
                'code'     => $validated['code'] ?? $invoice->code,
                'name'     => $validated['name'],
                'desc'     => $validated['desc'] ?? null,
                'supplier' => $validated['supplier'] ?? null,
                'status'   => $validated['status'] ?? $invoice->status,
                'date'     => $validated['date'],
                'type'     => $validated['type'] ?? $invoice->type,
            ]);

            // clear & re-create items
            $invoice->invoice_products()->delete();
            foreach ($validated['invoice_products'] as $p) {
                $invoice->invoice_products()->create([
                    'warehouseID' => $p['warehouseID'],
                    'productID'   => $p['productID'],
                    'quantity'    => $p['quantity'],
                    'unitID'      => $p['unitID'] ?? null,
                    'quality'     => $p['quality'] ?? null,
                    'slice'       => $p['slice'] ?? 0,
                    'price'       => $p['price'] ?? 0,
                    'status'      => 'Chờ duyệt',
                ]);
            }

            return $this->ok($this->mapInvoice($invoice->fresh('invoice_products')), 'Cập nhật phiếu thành công!');
        });
    }

    /**
     * DELETE /api/outputs/{id}
     */
    public function destroy($id)
    {
        return DB::transaction(function () use ($id) {
            $invoice = Invoice::with('invoice_products')->findOrFail($id);

            $invoice->invoice_products()->delete(); // nếu chưa bật CASCADE
            $invoice->delete();

            ActionHistory::create([
                'user_id'    => Auth::id(),
                'action_type' => 'delete',
                'model_type' => 'Invoice',
                'details'    => "Đã xoá phiếu: {$invoice->name} ({$invoice->code})",
            ]);

            return $this->ok([], 'Xoá phiếu thành công.');
        });
    }
}

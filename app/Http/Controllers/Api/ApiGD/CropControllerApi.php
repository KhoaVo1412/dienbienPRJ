<?php

namespace App\Http\Controllers\Api\ApiGD;

use App\Http\Controllers\Controller;
use App\Models\ActionHistory;
use App\Models\Plant;
use App\Models\PlotGD;
use App\Models\Variety;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class CropControllerApi extends Controller
{
    public function index()
    {
        // $plots = Plot::all();
        // $varieties = Variety::all();

        $all_plants = Plant::with('plot', 'variety')->orderBy('id', 'desc')->get();
        if ($all_plants->isNotEmpty()) {

            return response()->json([
                'data' => $all_plants,
                'status' => 200,
                'message' => 'Danh sách cây trồng.',
            ]);
        }
        return response()->json([
            'success' => false,
            'data' => 'Không tìm thấy dữ liệu.',
        ]);
    }
    public function store(Request $request, $id)
    {
        $request->validate([
            'plotID' => ['required', 'integer', 'exists:plots,id'],
            'RF_id'  => ['required', 'string', 'max:255'],
            'lat'    => ['required', 'numeric', 'between:-90,90'],
            'lng'    => ['required', 'numeric', 'between:-180,180'],
        ], [
            'plotID.required' => 'Vui lòng chọn lô.',
            'plotID.exists'   => 'Lô không tồn tại.',
            'RF_id.required'  => 'Vui lòng nhập mã RFID.',
            'lat.required'    => 'Vui lòng cung cấp vĩ độ (lat).',
            'lng.required'    => 'Vui lòng cung cấp kinh độ (lng).',
        ]);

        $plant = DB::transaction(function () use ($request, $id) {
            // Khóa hàng cây cần gắn (tránh race condition)
            $plant = Plant::lockForUpdate()->findOrFail($id);

            // Kiểm tra cây có thuộc lô không
            if ((int)$plant->plotID !== (int)$request->plotID) {
                abort(response()->json([
                    'success' => false,
                    'message' => 'Cây không thuộc lô đã chọn.',
                    'errors'  => ['plotID' => ['Cây không thuộc lô đã chọn.']],
                ], 422));
            }

            $rfid = trim($request->RF_id);

            // Check RFID đã gắn cho cây khác chưa tránh trùng
            $conflict = Plant::where('RF_id', $rfid)
                ->where('id', '!=', $plant->id)
                ->lockForUpdate()
                ->first();

            if ($conflict) {
                abort(response()->json([
                    'success' => false,
                    'message' => 'Mã RFID này đã được sử dụng cho cây khác.',
                    'errors'  => ['RF_id' => ['Mã RFID này đã được sử dụng cho cây khác.']],
                ], 422));
            }

            // Cập nhật RFID + toạ độ trong lô đã chọn
            $old = $plant->RF_id;
            $plant->RF_id = $rfid;
            $plant->lat   = $request->lat;
            $plant->lng   = $request->lng;
            $plant->save();

            ActionHistory::create([
                'user_id'     => Auth::id(),
                'action_type' => 'assign_rfid',
                'model_type'  => 'Plant',
                'details'     => "Gắn RFID {$rfid} cho cây {$plant->plantCode} tại lô {$plant->plotID}"
                    . ($old ? " (từ RFID cũ: {$old})" : '')
                    . " | lat: {$plant->lat}, lng: {$plant->lng}",
            ]);

            return $plant;
        });

        // Thông tin plot + variety
        $plant->load(['plot', 'variety']);

        return response()->json([
            'success' => true,
            'message' => 'Gắn RFID cho cây thành công.',
            'data'    => [
                'plant'   => $plant,
                'plot'    => $plant->plot,
                'variety' => $plant->variety,
            ],
        ], 200);
    }
    // public function store(Request $request)
    // {
    //     try {
    //         $validated = $request->validate([
    //             'plantCode'  => ['required', 'string', 'max:255'],
    //             'varietyID'  => ['required', 'exists:varieties,id'],
    //             'plotID'     => ['required', 'exists:plots,id'],
    //             'year'       => ['required', 'integer'],
    //             'RF_id'      => ['required', 'string', 'max:255', 'unique:plants,RF_id'],
    //             'statusTree' => ['nullable', 'string', 'max:255'],
    //             'status'     => ['nullable', 'string', 'max:255'],
    //             'lat'        => ['nullable', 'numeric', 'between:-90,90'],
    //             'lng'        => ['nullable', 'numeric', 'between:-180,180'],
    //         ], [
    //             'RF_id.unique' => 'Mã RFID này đã được sử dụng cho cây khác.',
    //             'RF_id.required' => 'Vui lòng nhập mã RFID.',
    //             'varietyID.exists' => 'Giống cây không tồn tại.',
    //             'plotID.exists' => 'Lô trồng không tồn tại.'
    //         ]);
    //         $plant = DB::transaction(function () use ($validated) {
    //             $plant = Plant::create([
    //                 'plantCode'  => $validated['plantCode'],
    //                 'varietyID'  => $validated['varietyID'],
    //                 'plotID'     => $validated['plotID'],
    //                 'year'       => $validated['year'],
    //                 'RF_id'      => $validated['RF_id'],
    //                 'statusTree' => $validated['statusTree'] ?? null,
    //                 'status'     => $validated['status'] ?? 'Hoạt động',
    //                 'lat'        => $validated['lat'] ?? null,
    //                 'lng'        => $validated['lng'] ?? null,
    //             ]);

    //             ActionHistory::create([
    //                 'user_id'     => Auth::id(),
    //                 'action_type' => 'create',
    //                 'model_type'  => 'Plant',
    //                 'details'     => "Đã tạo cây: {$plant->plantCode}",
    //             ]);

    //             return $plant;
    //         });
    //         $plant->load(['plot', 'variety']);

    //         return response()->json([
    //             'success' => true,
    //             'message' => 'Tạo cây thành công.',
    //             'data'    => [
    //                 'plant'   => $plant,
    //                 'plot'    => $plant->plot,
    //                 'variety' => $plant->variety,
    //             ],
    //         ], 201);
    //     } catch (\Illuminate\Validation\ValidationException $e) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Dữ liệu không hợp lệ.',
    //             'errors'  => $e->errors(),
    //         ], 422);
    //     } catch (\Throwable $e) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Tạo cây thất bại.',
    //             'error'   => $e->getMessage(),
    //         ], 500);
    //     }
    // }


    public function detail($id)
    {
        $all_plants = Plant::with('plot', 'variety')->find($id);;

        if (!$all_plants) {
            return response()->json([
                'message' => 'Cây trồng không tồn tại.'
            ], 404);
        }

        return response()->json([
            'status' => 200,
            'data' => $all_plants,
            'message' => 'Chi tiết cây trồng.'
        ], 200);
    }
}

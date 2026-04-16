<?php

namespace App\Http\Controllers\Api\ApiGD;

use App\Http\Controllers\Controller;
use App\Http\Resources\PlantResource;
use App\Models\Plant;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class NfcControllerApi extends Controller
{
    /**
     * /api/nfc/scan
     * Ưu tiên RFID; nếu không có hoặc không match → fallback theo GPS
     */
    public function scan(Request $request)
    {
        $data = $request->validate([
            'rfid'     => ['nullable', 'string', 'max:191', 'required_without_all:lat,lng'],
            'lat'      => ['nullable', 'numeric', 'between:-90,90', 'required_without:rfid'],
            'lng'      => ['nullable', 'numeric', 'between:-180,180', 'required_with:lat'],
            'accuracy' => ['nullable', 'numeric', 'min:0'],
        ], [
            'rfid.required_without_all' => 'Thiếu rfid hoặc toạ độ.',
            'lat.required_without'      => 'Khi không có rfid thì phải gửi lat.',
            'lng.required_with'         => 'Khi có lat thì phải gửi kèm lng.',
        ]);

        // 1) RFID
        if (!empty($data['rfid'])) {
            $plant = Plant::with(['plot', 'variety'])
                ->where('RF_id', strtoupper(trim($data['rfid'])))
                ->first();

            if ($plant) {
                return response()->json([
                    'success'  => true,
                    'found_by' => 'rfid',
                    'data'     => new PlantResource($plant),
                    'meta'     => ['queried_at' => Carbon::now()->toIso8601String()],
                ]);
            }
            // rơi xuống GPS nếu có toạ độ
        }

        // 2) GPS fallback (cây cách nhau ~3m → dùng 6m mặc định)
        if (!empty($data['lat']) && !empty($data['lng'])) {
            $radius = (int) max(($data['accuracy'] ?? 0), 6);
            $radius = min($radius, 80);

            $plant = Plant::with(['plot', 'variety'])
                ->withinRadius($data['lat'], $data['lng'], $radius)
                ->orderByDistance()
                ->first();

            if ($plant) {
                return response()->json([
                    'success'  => true,
                    'found_by' => 'geo',
                    'data'     => new PlantResource($plant),
                    'meta'     => [
                        'queried_at'    => Carbon::now()->toIso8601String(),
                        'radius_used_m' => $radius,
                        'distance_m'    => round((float)($plant->distance_m ?? 0), 2),
                    ],
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => "Không tìm thấy cây nào trong bán kính {$radius}m.",
            ], 404);
        }

        // Phòng hờ (validate đã chặn)
        return response()->json([
            'success' => false,
            'message' => 'Thiếu RFID hoặc toạ độ để xác định cây.',
        ], 422);
    }

    /**
     * /api/nfc/resolve-by-location
     * Tìm cây gần nhất theo toạ độ (không cần RFID)
     */
    public function resolveByLocation(Request $request)
    {
        $data = $request->validate([
            'lat'      => ['required', 'numeric', 'between:-90,90'],
            'lng'      => ['required', 'numeric', 'between:-180,180'],
            'accuracy' => ['nullable', 'numeric', 'min:0'],
            'plot_id'  => ['nullable', 'integer', 'exists:plots,id'],
            'radius'   => ['nullable', 'integer', 'min:5', 'max:200'],
        ]);

        $radius = (int) ($data['radius'] ?? max((int)($data['accuracy'] ?? 0), 6));
        $radius = min($radius, 80);

        $q = Plant::with(['plot', 'variety'])
            ->withinRadius($data['lat'], $data['lng'], $radius);

        if (!empty($data['plot_id'])) {
            $q->where('plotID', $data['plot_id']);
        }

        $plant = $q->orderByDistance()->first();

        if (!$plant) {
            return response()->json([
                'success' => false,
                'message' => "Không tìm thấy cây nào trong bán kính {$radius}m.",
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data'    => new PlantResource($plant),
            'meta'    => [
                'queried_at'    => Carbon::now()->toIso8601String(),
                'radius_used_m' => $radius,
                'distance_m'    => round((float)($plant->distance_m ?? 0), 2),
                'resolved_by'   => 'geo',
                'plot_hint'     => $data['plot_id'] ?? null,
            ],
        ]);
    }

    /**
     * /api/nfc/resolve-by-neighbors
     * Mất thẻ → tìm nhờ cây xung quanh, trả match chắc hoặc danh sách ứng viên
     */
    public function resolveByNeighbors(Request $request)
    {
        $data = $request->validate([
            'lat'     => ['required', 'numeric', 'between:-90,90'],
            'lng'     => ['required', 'numeric', 'between:-180,180'],
            'plot_id' => ['nullable', 'integer', 'exists:plots,id'],
        ]);

        // B1: gom láng giềng trong 6m
        $neighbors = $this->neighbors($data['lat'], $data['lng'], 6, $data['plot_id']);

        // B2: nếu rỗng → mở rộng 9m
        if ($neighbors->isEmpty()) {
            $neighbors = $this->neighbors($data['lat'], $data['lng'], 9, $data['plot_id']);
            if ($neighbors->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Không tìm thấy cây lân cận trong bán kính 9m.',
                ], 404);
            }
        }

        // ưu tiên cùng plot nếu truyền vào
        $neighborsPreferred = !empty($data['plot_id'])
            ? $neighbors->where('plotID', $data['plot_id'])->values()
            : $neighbors;

        $nearest = $neighborsPreferred->first() ?? $neighbors->first();
        $d = (float) ($nearest->distance_m ?? 9999);

        // Quy tắc quyết định
        if ($d <= 1.8) {
            return response()->json([
                'success'  => true,
                'found_by' => 'geo_strict',
                'data'     => new PlantResource($nearest->load(['plot', 'variety'])),
                'meta'     => ['distance_m' => round($d, 2), 'radius_used_m' => $nearest->_radius_used],
            ]);
        }

        // Cần xác nhận: trả candidates top-5
        $candidates = ($neighborsPreferred->count() ? $neighborsPreferred : $neighbors)
            ->take(5)
            ->map(fn($p) => [
                'id' => $p->id,
                'plantCode' => $p->plantCode,
                'plotID' => $p->plotID,
                'lat' => $p->lat,
                'lng' => $p->lng,
                'distance_m' => round((float)$p->distance_m, 2),
            ])->values();

        return response()->json([
            'success' => true,
            'found_by' => 'geo_candidates',
            'needs_confirmation' => true,
            'candidates' => $candidates,
            'meta' => [
                'nearest_m' => round($d, 2),
                'radius_used_m' => $neighbors->first()->_radius_used,
            ]
        ]);
    }

    private function neighbors(float $lat, float $lng, int $radius, ?int $plotId = null)
    {
        $q = Plant::withDistance($lat, $lng)
            ->having('distance_m', '<=', $radius)
            ->orderBy('distance_m')
            ->with(['plot', 'variety'])
            ->limit(10);

        if ($plotId) $q->where('plotID', $plotId);

        $rows = $q->get();
        $rows->each(fn($p) => $p->_radius_used = $radius);
        return $rows;
    }
}

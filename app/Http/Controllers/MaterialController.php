<?php

namespace App\Http\Controllers;

use App\Models\Rubber;
use App\Models\Plot;
use App\Models\CuringArea;
use App\Models\Farm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Carbon\Carbon;

class MaterialController extends Controller
{
    private function clean(string $s): string
    {
        return trim(preg_replace('/[\x{00A0}\x{200B}]+/u', ' ', $s));
    }
    private function splitDash(string $s): array
    {
        return array_filter(preg_split('/\s*-\s*/u', $s));
    }
    private function extractTeamNum(string $s): ?int
    {
        if (preg_match('/(\d+)/', $s, $m)) return (int) $m[1];
        return null;
    }
    private function normalizeSource(?string $s): string
    {
        $s = $s ?? '';
        $s = preg_replace('/[\x{00A0}\x{200B}]+/u', ' ', $s);
        $s = trim($s);
        $s = preg_split('/\s*-\s*/u', $s, 2)[0] ?? $s;
        return mb_strtoupper($s, 'UTF-8');
    }
    private function getCuringAreaForMDC($nguon_goc)
    {
        $codes = [
            "NT1" => 'NLNT1',
            "NT2" => 'NLNT2',
            "NT3" => 'NLNT3',
            "NT4" => 'NLNT4',
            "NT5" => 'NLNT5',
            "NT6" => 'NLNT6',
            "NT7" => 'NLNT7',
            "NT8" => 'NLNT8',
            "FARM 1" => 'NLNT1',
            "FARM 2" => 'NLNT2',
            "FARM 3" => 'NLNT3',
            "FARM 4" => 'NLNT4',
            "FARM 5" => 'NLNT5',
            "FARM 6" => 'NLNT6',
            "FARM 7" => 'NLNT7',
            "FARM 8" => 'NLNT8',
            "TNSI" => 'NLTNSR',
            "TÂY NINH SR" => 'NLTNSR',
            "TNSR" => 'TNSR',
        ];
        if (isset($codes[$nguon_goc])) {
            return CuringArea::where('code', $codes[$nguon_goc])->first();
        }
        return CuringArea::where('code', 'NLTM')->first();
    }
    private function getCuringAreaForMuday($nguon_goc)
    {
        $codes = [
            "FARM 1" => 'MDCR',
            "FARM 2" => 'MDCR',
            "FARM 3" => 'MDCR',
            "FARM 4" => 'MDBH',
            "FARM 5" => 'MDBH',
            "FARM 6" => 'MDCR',
            "FARM 7" => 'MDBH',
            "FARM 8" => 'MDBH',
            "NT1" => 'MDCR',
            "NT2" => 'MDCR',
            "NT3" => 'MDCR',
            "NT4" => 'MDBH',
            "NT5" => 'MDBH',
            "NT6" => 'MDCR',
            "NT7" => 'MDBH',
            "NT8" => 'MDBH',
        ];
        if (isset($codes[$nguon_goc])) {
            return CuringArea::where('code', $codes[$nguon_goc])->first();
        }
        return CuringArea::where('code', 'NLTMMD')->first();
    }
    private function getFarmByNguonGoc($nguon_goc)
    {
        $farmCodes = [
            "NT1" => 'NT1',
            "NT2" => 'NT2',
            "NT3" => 'NT3',
            "NT4" => 'NT4',
            "NT5" => 'NT5',
            "NT6" => 'NT6',
            "NT7" => 'NT7',
            "NT8" => 'NT8',
            "FARM 1" => 'NT1',
            "FARM 2" => 'NT2',
            "FARM 3" => 'NT3',
            "FARM 4" => 'NT4',
            "FARM 5" => 'NT5',
            "FARM 6" => 'NT6',
            "FARM 7" => 'NT7',
            "FARM 8" => 'NT8',
            "TNSI" => 'TNSR',
            "TÂY NINH SR" => 'TNSR',
            "TNSR" => 'TNSR',
        ];
        if (isset($farmCodes[$nguon_goc])) {
            return Farm::where('code', $farmCodes[$nguon_goc])->first();
        }
        return Farm::where('code', 'TM')->first();
    }
    public function insert(Request $request)
    {
        $trace = (string) Str::uuid();
        Log::info('material.insert:start', ['trace' => $trace]);
        $farm_map = [
            'NT1' => 'FARM 1',
            'NT2' => 'FARM 2',
            'NT3' => 'FARM 3',
            'NT4' => 'FARM 4',
            'NT5' => 'FARM 5',
            'NT6' => 'FARM 6',
            'NT7' => 'FARM 7',
            'NT8' => 'FARM 8',
            'FARM 1' => 'FARM 1',
            'FARM 2' => 'FARM 2',
            'FARM 3' => 'FARM 3',
            'FARM 4' => 'FARM 4',
            'FARM 5' => 'FARM 5',
            'FARM 6' => 'FARM 6',
            'FARM 7' => 'FARM 7',
            'FARM 8' => 'FARM 8',
            "TÂY NINH SR" => 'TNSR',
            "TNSI" => 'TNSR'
        ];
        try {
            $rubberRecords = $request->json()->all();
            if (!is_array($rubberRecords)) {
                return response()->json(['message' => 'Payload phải là mảng JSON các phiếu'], 422);
            }
            $rubberData = [];
            $failedEntries = [];
            foreach ($rubberRecords as $item) {
                $loaiPhieu = (string)($item['loai_phieu'] ?? '');
                if ($loaiPhieu === 'Phiếu Xuất') continue;
                if (empty($item['khoi_luong_mu']) || empty($item['gio_can_tong']) || empty($item['gio_can_bi'])) {
                    $failedEntries[] = $item['so_phieu'] ?? '(unknown)';
                    Log::warning('material.insert:missing_required', ['trace' => $trace, 'so_phieu' => $item['so_phieu'] ?? null]);
                    continue;
                }
                $soPhieu = (string)($item['so_phieu'] ?? '');
                $nguonGocRaw = (string)($item['nguon_goc'] ?? '');
                $nguonGocKey = $this->normalizeSource($nguonGocRaw);
                $chungLoai   = (string)($item['chung_loai'] ?? '');
                $existingRecord = Rubber::where('package_code', $soPhieu)->first();
                $farm = $this->getFarmByNguonGoc($nguonGocKey);
                if (!$farm) {
                    Log::info('material.insert:farm_not_found', [
                        'trace' => $trace,
                        'so_phieu' => $soPhieu,
                        'nguon_goc_raw' => $nguonGocRaw,
                        'nguon_goc_key' => $nguonGocKey
                    ]);
                }
                if (in_array($chungLoai, ["MỦ ĐÔNG CHÉN", "MĐC GIA CÔNG", 'MDC', 'Rubber cup lump'], true)) {
                    $curingArea = $this->getCuringAreaForMDC($nguonGocKey);
                } elseif (in_array($chungLoai, ["MỦ DÂY", "THU MUA MD", 'MD', 'Rubber tree lace'], true)) {
                    $curingArea = $this->getCuringAreaForMuday($nguonGocKey);
                } else {
                    $curingArea = CuringArea::where('code', 'NLTM')->first();
                }
                $common = [
                    'or_time'           => $item['thoi_gian'] ?? null,
                    'truck_name'        => $item['bien_so_xe'] ?? null,
                    'farm_name'         => $farm_map[$nguonGocKey] ?? $nguonGocRaw,
                    'fresh_weight'      => $item['khoi_luong_mu'] ?? null,
                    'latex_type'        => ($chungLoai === "MDC" ? "Rubber cup lump" : ($chungLoai === "MD" ? "Rubber tree lace" : $chungLoai)),
                    'latex_code'        => $chungLoai,
                    'trong_luong_vao'   => $item['so_can_tong'] ?? null,
                    'trong_luong_ra'    => $item['so_can_bi'] ?? null,
                    'khoi_luong_phieu'  => $item['so_can_phieu'] ?? null,
                    'time_di'           => $item['gio_can_tong'] ?? null,
                    'time_ve'           => $item['gio_can_bi'] ?? null,
                    'kho'               => $item['kho'] ?? null,
                    'tai_xe'            => $item['tai_xe'] ?? null,
                    'loai_phieu'        => $loaiPhieu,
                    'lat_cao'           => $item['lat_cao'] ?? null,
                    'ten_lo'            => $item['ten_lo'] ?? null,
                    'ip_address'        => $request->ip(),
                    'updated_at'        => now(),
                ];
                if ($farm)       $common['farm_id'] = $farm->id;
                if ($curingArea) $common['receiving_place_id'] = $curingArea->id;
                if ($existingRecord) {
                    if (in_array((int)$existingRecord->input_status, [0, 2, 3], true)) {
                        $common['dry_weight'] = $existingRecord->drc_percentage
                            ? (($item['khoi_luong_mu'] ?? 0) * $existingRecord->drc_percentage / 100)
                            : null;

                        $existingRecord->update($common);
                        $this->attachPlots($existingRecord, $trace, 'update');
                    } else {
                        $failedEntries[] = $soPhieu;
                    }
                    continue;
                }
                $data = array_merge([
                    'status'       => 0,
                    'package_code' => $soPhieu,
                    'created_at'   => now(),
                ], $common);
                $rubberData[] = $data;
            }
            if (!empty($rubberData)) {
                Rubber::insert($rubberData);
            }
            if (!empty($rubberData)) {
                $insertedRubbers = Rubber::whereIn(
                    'package_code',
                    collect($rubberData)->pluck('package_code')->filter()->values()
                )->get();
                foreach ($insertedRubbers as $rubber) {
                    if (!empty($rubber->time_ve)) {
                        try {
                            $dt = Carbon::parse($rubber->time_ve);
                            $rubber->date = $dt->toDateString();
                            $rubber->time = $dt->format('H:i:s');
                        } catch (\Throwable $e) {
                            $datePart = substr($rubber->time_ve, 0, 10);
                            $timePart = substr($rubber->time_ve, 11);
                            try {
                                $rubber->date = Carbon::createFromFormat('d-m-Y', $datePart)->format('Y-m-d');
                                $rubber->time = $timePart ?: null;
                            } catch (\Throwable $e2) {
                                Log::warning('material.insert:bad_time_ve', [
                                    'trace' => $trace,
                                    'id' => $rubber->id,
                                    'time_ve' => $rubber->time_ve
                                ]);
                            }
                        }
                        $rubber->save();
                    }
                    $this->attachPlots($rubber, $trace, 'insert');
                }
            }
            if (count($failedEntries) > 0) {
                return response()->json([
                    'message'   => 'Vui lòng kiểm tra lại',
                    'Phiếu lỗi' => $failedEntries,
                ]);
            }
            return response()->json([
                'message' => 'Dữ liệu đã được lưu thành công',
                'data'    => $rubberData
            ]);
        } catch (\Throwable $e) {
            Log::error('material.insert:EXCEPTION', [
                'trace' => $trace,
                'msg' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);
            return response()->json(['message' => 'Lỗi server', 'trace' => $trace], 500);
        }
    }
    private function attachPlots(Rubber $model, string $trace, string $phase = 'update'): void
    {
        if (!$model->farm_id || !$model->lat_cao || !$model->ten_lo) return;
        $latCaoItems = array_filter(array_map([$this, 'clean'], explode(';', (string)$model->lat_cao)));
        $syncData = [];
        foreach ($latCaoItems as $latCaoItem) {
            $parts = $this->splitDash($latCaoItem);
            if (count($parts) < 2) {
                continue;
            }
            [$keyRaw, $value] = $parts;
            $keyRaw = preg_replace('/^(TEAM|ZONE)\s*/i', '', $this->clean($keyRaw));
            $teamNum = $this->extractTeamNum($keyRaw);
            if (!$teamNum) {
                continue;
            }
            $plots = Plot::where('farm_id', $model->farm_id)
                ->where(function ($q) use ($teamNum) {
                    $q->where('to_nt', (string)$teamNum)
                        ->orWhere('to_nt', 'ZONE ' . $teamNum)
                        ->orWhereRaw('CAST(SUBSTRING_INDEX(to_nt, " ", -1) AS UNSIGNED) = ?', [$teamNum]);
                })
                ->where(function ($query) use ($value) {
                    foreach (explode(',', (string)$value) as $val) {
                        $val = $this->clean($val);
                        if ($val !== '') $query->orWhere('lat_cao', 'like', '%' . $val . '%');
                    }
                })
                ->get();
            if ($plots->isNotEmpty()) {
                foreach ($plots as $lo) {
                    $syncData[$lo->id] = [
                        'to_nt'   => (string)$teamNum,
                        'lat_cao' => $value,
                    ];
                }
            }
        }
        if (!empty($syncData)) {
            if ($phase === 'update') {
                $model->plots()->syncWithoutDetaching($syncData);
            } else {
                $model->plots()->attach($syncData);
            }
        } else {
            Log::info('material.insert:no_plots_matched', [
                'trace' => $trace,
                'phase' => $phase,
                'rubber_id' => $model->id,
                'farm_id' => $model->farm_id,
                'lat_cao' => $model->lat_cao,
                'ten_lo' => $model->ten_lo
            ]);
        }
    }
    
    public function createFactoryEntry()
    {
        return view('factory.factory_material_entry');
    }

    public function storeFactoryData(Request $request)
    {
        $trace = (string) Str::uuid();
        Log::info('factory.material.store:start', ['trace' => $trace]);

        $farm_map = [
            'NT1' => 'FARM 1',
            'NT2' => 'FARM 2',
            'NT3' => 'FARM 3',
            'NT4' => 'FARM 4',
            'NT5' => 'FARM 5',
            'NT6' => 'FARM 6',
            'NT7' => 'FARM 7',
            'NT8' => 'FARM 8',
            'FARM 1' => 'FARM 1',
            'FARM 2' => 'FARM 2',
            'FARM 3' => 'FARM 3',
            'FARM 4' => 'FARM 4',
            'FARM 5' => 'FARM 5',
            'FARM 6' => 'FARM 6',
            'FARM 7' => 'FARM 7',
            'FARM 8' => 'FARM 8',
            "TÂY NINH SR" => 'TNSR',
            "TNSI" => 'TNSR'
        ];

        try {
            // Validation
            $request->validate([
                'so_phieu' => 'required',
                'nguon_goc' => 'required',
                'chung_loai' => 'required',
                'loai_phieu' => 'required',
                'khoi_luong_mu' => 'required|numeric',
            ]);

            $loaiPhieu = (string)$request->loai_phieu;

            $soPhieu = (string)$request->so_phieu;
            $nguonGocRaw = (string)$request->nguon_goc;
            $nguonGocKey = $this->normalizeSource($nguonGocRaw);
            $chungLoai   = (string)$request->chung_loai;

            // Kiểm tra phiếu đã tồn tại
            $existingRecord = Rubber::where('package_code', $soPhieu)->first();
            
            // Lấy thông tin Farm và CuringArea
            $farm = $this->getFarmByNguonGoc($nguonGocKey);
            
            if (!$farm) {
                Log::info('factory.material.store:farm_not_found', [
                    'trace' => $trace,
                    'so_phieu' => $soPhieu,
                    'nguon_goc_raw' => $nguonGocRaw,
                    'nguon_goc_key' => $nguonGocKey
                ]);
            }

            // Xác định CuringArea dựa trên chủng loại
            if (in_array($chungLoai, ["MỦ ĐÔNG CHÉN", "MĐC GIA CÔNG", 'MDC', 'Rubber cup lump'], true)) {
                $curingArea = $this->getCuringAreaForMDC($nguonGocKey);
            } elseif (in_array($chungLoai, ["MỦ DÂY", "THU MUA MD", 'MD', 'Rubber tree lace'], true)) {
                $curingArea = $this->getCuringAreaForMuday($nguonGocKey);
            } else {
                $curingArea = CuringArea::where('code', 'NLTM')->first();
            }

            // Chuẩn bị dữ liệu chung
            $common = [
                'or_time'           => $request->thoi_gian ?? now(),
                'truck_name'        => $request->bien_so_xe,
                'farm_name'         => $farm_map[$nguonGocKey] ?? $nguonGocRaw,
                'fresh_weight'      => $request->khoi_luong_mu,
                'latex_type'        => ($chungLoai === "MDC" ? "Rubber cup lump" : ($chungLoai === "MD" ? "Rubber tree lace" : $chungLoai)),
                'latex_code'        => $chungLoai,
                'trong_luong_vao'   => $request->so_can_tong,
                'trong_luong_ra'    => $request->so_can_bi,
                'khoi_luong_phieu'  => $request->so_can_phieu,
                'time_di'           => $request->gio_can_tong,
                'time_ve'           => $request->gio_can_bi,
                'kho'               => $request->kho,
                'tai_xe'            => $request->tai_xe,
                'loai_phieu'        => $loaiPhieu,
                'lat_cao'           => $request->lat_cao,
                'ten_lo'            => $request->ten_lo,
                'note'              => $request->note,
                'ip_address'        => $request->ip(),
                'updated_at'        => now(),
            ];

            if ($farm)       $common['farm_id'] = $farm->id;
            if ($curingArea) $common['receiving_place_id'] = $curingArea->id;

            // Xử lý date và time từ time_ve
            if (!empty($request->gio_can_bi)) {
                try {
                    $dt = Carbon::parse($request->gio_can_bi);
                    $common['date'] = $dt->toDateString();
                    $common['time'] = $dt->format('H:i:s');
                } catch (\Throwable $e) {
                    Log::warning('factory.material.store:bad_time_ve', [
                        'trace' => $trace,
                        'time_ve' => $request->gio_can_bi
                    ]);
                }
            } elseif (!empty($request->thoi_gian)) {
                try {
                    $dt = Carbon::parse($request->thoi_gian);
                    $common['date'] = $dt->toDateString();
                    $common['time'] = $dt->format('H:i:s');
                } catch (\Throwable $e) {
                    // Ignore
                }
            }

            // Cập nhật hoặc tạo mới
            if ($existingRecord) {
                if (in_array((int)$existingRecord->input_status, [0, 2, 3], true)) {
                    $common['dry_weight'] = $existingRecord->drc_percentage
                        ? (($request->khoi_luong_mu ?? 0) * $existingRecord->drc_percentage / 100)
                        : null;

                    $existingRecord->update($common);
                    $this->attachPlots($existingRecord, $trace, 'update');
                    
                    return redirect()->back()->with('success', 'Dữ liệu đã được cập nhật thành công!');
                } else {
                    return redirect()->back()->with('error', 'Phiếu này không thể cập nhật do trạng thái không hợp lệ.')->withInput();
                }
            }

            // Tạo mới
            $data = array_merge([
                'status'       => 0,
                'package_code' => $soPhieu,
                'created_at'   => now(),
            ], $common);

            $rubber = Rubber::create($data);
            
            // Cập nhật tồn kho (containing) của CuringArea
            if ($curingArea) {
                // Sử dụng dry_weight nếu có, nếu không lấy weight theo phiếu
                $weightToChange = $rubber->dry_weight ?: $rubber->fresh_weight;
                
                if ($loaiPhieu === 'Phiếu Nhập') {
                    $curingArea->containing += $weightToChange;
                } elseif ($loaiPhieu === 'Phiếu Xuất') {
                    $curingArea->containing -= $weightToChange;
                }
                $curingArea->save();
            }

            // Attach plots nếu có
            $this->attachPlots($rubber, $trace, 'insert');

            Log::info('factory.material.store:success', [
                'trace' => $trace,
                'id' => $rubber->id
            ]);

            return redirect()->back()->with('success', 'Dữ liệu nguyên liệu nhà máy đã được lưu thành công!');

        } catch (\Throwable $e) {
            Log::error('factory.material.store:EXCEPTION', [
                'trace' => $trace,
                'msg' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);
            return redirect()->back()->with('error', 'Đã xảy ra lỗi: ' . $e->getMessage())->withInput();
        }
    }
}

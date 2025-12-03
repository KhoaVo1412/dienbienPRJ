<?php

namespace App\Imports;

use App\Models\Plot;
use Illuminate\Support\Str;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class UpdatePlotImport implements ToCollection, WithHeadingRow
{
    public array $summary = [
        'updated' => 0,
        'skipped' => 0,
        'errors'  => [],
    ];

    public function collection(Collection $rows)
    {
        foreach ($rows as $i => $row) {
            $line = $i + 2; // vì dòng 1 là heading
            $idLo       = trim((string)($row['id_lo']     ?? '')); // Excel: ID lô
            $tenLoRaw   = trim((string)($row['ten_lo']    ?? '')); // Excel: Tên lô
            $khuVuc     = (string)($row['khu_vuc']        ?? '');  // Excel: Khu vực
            $phienCao   = (string)($row['phien_cao']      ?? '');  // Excel: Phiên cạo
            $tuoiCaoRaw = (string)($row['tuoi_cao']        ?? '');  // Excel: nếu có cột này
            $tenLo = $this->normalizeName($tenLoRaw);

            if ($idLo === '' || $tenLo === '') {
                $this->skip($line, 'Thiếu id_lo hoặc tenlo (cần cả hai)');
                continue;
            }
            $plot = Plot::whereRaw('LOWER(TRIM(id_lo)) = ?', [mb_strtolower($idLo)])
                ->whereRaw('LOWER(TRIM(tenlo)) = ?', [mb_strtolower($tenLo)])
                ->first();

            if (!$plot) {
                $this->skip($line, "Không tìm thấy lô trùng khớp cả id_lo='{$idLo}' và tenlo='{$tenLoRaw}'");
                continue;
            }

            $dirty = [];
            if ($khuVuc   !== '') $dirty['to_nt']    = $khuVuc;     // Excel Khu vực -> DB to_nt
            if ($phienCao !== '') $dirty['lat_cao']  = $phienCao;   // Excel Phiên cạo -> DB lat_cao
            if ($tuoiCaoRaw !== '') $dirty['tuoicao'] = $tuoiCaoRaw; // Excel tuoicao -> DB tuoicao

            if (empty($dirty)) {
                $this->skip($line, 'Không có trường nào để cập nhật');
                continue;
            }

            $plot->fill($dirty);

            if ($plot->isDirty()) {
                $plot->save();
                $this->summary['updated']++;
            } else {
                $this->skip($line, 'Giá trị không thay đổi');
            }
        }
    }


    private function findByName(string $tenLo): ?Plot
    {
        if ($tenLo === '') return null;
        $candidates = Plot::query()
            ->whereRaw('LOWER(TRIM(tenlo)) = ?', [Str::lower(trim($tenLo))])
            ->get();
        if ($candidates->count() === 1) return $candidates->first();
        return null;
    }

    private function normalizeName(string $name): string
    {
        $name = str_replace(["\xC2\xA0", "\xE2\x80\x8B"], ' ', $name);
        $name = str_replace(['–', '—'], '-', $name);
        $name = preg_replace('/\s+/u', ' ', trim($name));
        return $name ?? '';
    }

    private function skip(int $line, string $reason): void
    {
        $this->summary['skipped']++;
        $this->summary['errors'][] = "Dòng {$line}: {$reason}";
    }
}

<?php

namespace App\Exports;

use App\Models\Rolling;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;

class CvTtExport implements FromCollection, WithHeadings, WithStyles, WithMapping
{
    protected int $rowCount = 0;
    protected ?string $startDate;
    protected ?string $endDate;
    protected $areaFilter;

    public function __construct($startDate = null, $endDate = null, $areaFilter = null)
    {
        // $startDate/$endDate đã là Y-m-d (chuẩn hoá ở Controller)
        $this->startDate  = $startDate ?: null;
        $this->endDate    = $endDate   ?: null;
        $this->areaFilter = $areaFilter ?: null;
    }

    public function collection()
    {
        $q = Rolling::select([
            'rubber_warehouses.time',
            'rubber_warehouses.date',          // để Carbon cast
            'curing_areas.code as curing_area_code',
            'farms.name as farm_name',
            'rubber_warehouses.impurity_removing',
            'rubber_warehouses.date_curing',   // để Carbon cast
            'rubber_warehouses.timeRoll',
            'rubber_warehouses.weight_to_roll',
            DB::raw("IFNULL(CONCAT(curing_houses.code, IF(rubber_warehouses.location IS NOT NULL AND rubber_warehouses.location != '', CONCAT(' - ', rubber_warehouses.location), '')), curing_houses.code) as curing_house_code"),
        ])
            ->join('curing_areas', 'rubber_warehouses.curing_area_id', '=', 'curing_areas.id')
            ->join('farms', 'curing_areas.farm_id', '=', 'farms.id')
            ->join('curing_houses', 'rubber_warehouses.curing_house_id', '=', 'curing_houses.id');

        if ($this->areaFilter !== null && $this->areaFilter !== '') {
            $q->where('rubber_warehouses.curing_area_id', $this->areaFilter);
        }

        if ($this->startDate && $this->endDate) {
            $q->whereBetween('rubber_warehouses.date', [$this->startDate, $this->endDate]);
        } elseif ($this->startDate) {
            $q->whereDate('rubber_warehouses.date', '=', $this->startDate);
        } elseif ($this->endDate) {
            $q->whereDate('rubber_warehouses.date', '=', $this->endDate);
        }

        $q->orderBy('rubber_warehouses.date', 'asc');
        $data = $q->get();
        $data->transform(function ($item) {
            $date       = $item->date instanceof Carbon ? $item->date : $this->parseDbDateTime($item->date);
            $dateRecv   = $item->date_curing instanceof Carbon ? $item->date_curing : $this->parseDbDateTime($item->date_curing);
            // Hiển thị dd/mm/YYYY
            $item->date_display = $date?->format('d/m/Y') ?? '';
            $item->d_c          = $dateRecv?->format('d/m/Y') ?? '';
            if ($date && $dateRecv) {
                // $item->days_difference = $dateRecv->diffInDays($date, false);
                $diff = $dateRecv->diffInDays($date, false);
                $item->days_difference = $diff >= 0 ? $diff : 0;
            } else {
                $item->days_difference = 0;
            }
            // Ngày dự kiến chế biến = ngày cán vắt + 30 ngày
            $item->c1 = $date ? $date->copy()->addDays(30)->format('d/m/Y') : '';
            // Giá trị cố định
            $item->thickness = '15-20 mm';
            return $item;
        });

        $this->rowCount = $data->count();
        return $data;
    }

    private function parseDbDateTime($val): ?Carbon
    {
        if (empty($val)) return null;
        $s = trim((string)$val);

        if (preg_match('/^\d{4}-\d{2}-\d{2}\s+\d{2}:\d{2}:\d{2}$/', $s)) {
            try {
                return Carbon::createFromFormat('Y-m-d H:i:s', $s);
            } catch (\Throwable $e) {
                return null;
            }
        }
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $s)) {
            try {
                return Carbon::createFromFormat('Y-m-d', $s);
            } catch (\Throwable $e) {
                return null;
            }
        }
        return null;
    }

    public function map($item): array
    {
        $days = (int)($item->days_difference ?? 0);
        return [
            $item->time,
            $item->date_display,       // d/m/Y từ Carbon
            $item->curing_area_code,
            $item->farm_name,
            $item->impurity_removing,
            $days === 0 ? '0' : $days,
            $item->d_c,                // d/m/Y từ Carbon
            $item->timeRoll,
            $item->weight_to_roll,
            $item->curing_house_code,
            $item->thickness,
            $item->c1 ?? '0',
            '',
        ];
    }


    public function headings(): array
    {
        return [
            ['C.R.C.K.2 APHIVATH'],
            ['CAOUTCHOUC CO.,LTD'],
            ['NHÀ MÁY CHẾ BIẾN STOUNG'],
            [],
            ['THEO DÕI XỬ LÝ CÁN TẠO TỜ VÀ TỒN TRỮ SẢN PHẨM CSR10,20'],
            [],
            [
                'Thời gian',
                'Ngày gia công',
                'Khu ngăn',
                'Nguồn gốc',
                'Tạp chất loại bỏ',
                'Thời gian tồn trữ (ngày)',
                'Thời gian tiếp nhận (ngày)',
                'Số lần cán',
                'Trọng lượng quy khô',
                'Nơi lưu trữ',
                'Bề dày tờ mủ sau cán',
                'Ước tính ngày chế biến',
                'Ký xác nhận'
            ]
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // Tiêu đề
        $sheet->getStyle('A1:A3')->getFont()->setBold(true)->setSize(14);
        $sheet->mergeCells('A1:C1')->getStyle('A1:C1')->getAlignment()->setHorizontal('center');
        $sheet->mergeCells('A2:C2')->getStyle('A2:C2')->getAlignment()->setHorizontal('center');
        $sheet->mergeCells('A3:C3')->getStyle('A3:C3')->getAlignment()->setHorizontal('center');

        // Tiêu đề chính
        $sheet->mergeCells('A5:M5');
        $sheet->getStyle('A5:M5')->getFont()->setBold(true)->setSize(12);
        $sheet->getStyle('A5:M5')->getAlignment()->setHorizontal('center');

        // Header
        $sheet->getStyle('A7:M7')->getFont()->setBold(true);
        $sheet->getStyle('A7:M7')->getAlignment()->setHorizontal('center')->setVertical('center');
        $sheet->getStyle('A7:M7')->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

        // Dữ liệu
        $sheet->getStyle('A8:M' . ($this->rowCount + 7))->getAlignment()->setHorizontal('center');
        $sheet->getStyle('A8:M' . ($this->rowCount + 7))->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

        // Rộng cột
        $sheet->getColumnDimension('A')->setWidth(17);
        $sheet->getColumnDimension('B')->setWidth(25);
        $sheet->getColumnDimension('C')->setWidth(15);
        $sheet->getColumnDimension('D')->setWidth(20);
        $sheet->getColumnDimension('E')->setWidth(25);
        $sheet->getColumnDimension('F')->setWidth(25);
        $sheet->getColumnDimension('G')->setWidth(20);
        $sheet->getColumnDimension('H')->setWidth(15);
        $sheet->getColumnDimension('I')->setWidth(20);
        $sheet->getColumnDimension('J')->setWidth(25);
        $sheet->getColumnDimension('K')->setWidth(25);
        $sheet->getColumnDimension('L')->setWidth(25);
        $sheet->getColumnDimension('M')->setWidth(25);

        $sheet->freezePane('A6');

        // Chữ ký
        $Row = $this->rowCount + 9;
        $sheet->setCellValue('A' . $Row, 'Người lập biểu');
        $sheet->setCellValue('H' . $Row, 'Người phụ trách');
        $sheet->mergeCells('A' . $Row . ':C' . $Row);
        $sheet->mergeCells('H' . $Row . ':H' . $Row);

        $sheet->setCellValue('A' . ($Row + 1), '(ký tên, ghi rõ họ tên)');
        $sheet->mergeCells('A' . ($Row + 1) . ':C' . ($Row + 1));
        $sheet->setCellValue('H' . ($Row + 1), '(ký tên, ghi rõ họ tên)');
        $sheet->mergeCells('H' . ($Row + 1) . ':H' . ($Row + 1));

        $sheet->getStyle('A' . $Row . ':H' . ($Row + 1))->applyFromArray([
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical'   => Alignment::VERTICAL_CENTER,
            ],
            'font' => ['bold' => true]
        ]);

        return [];
    }
}

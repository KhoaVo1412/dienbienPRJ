<?php

namespace App\Exports;

use App\Models\Rubber;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;

class TNNL_Export implements FromCollection, WithHeadings, WithStyles
{
    protected $rowCount;
    protected $startDate;
    protected $areaFilter;
    public function __construct($startDate = null, $areaFilter = null)
    {
        $this->startDate = $startDate;
        $this->areaFilter = $areaFilter;
    }
    public function collection()
    {
        $query = Rubber::select(
            DB::raw("DATE_FORMAT(STR_TO_DATE(rubber.time_di, '%d-%m-%Y %H:%i'), '%d-%m-%Y') as time_di"),
            'rubber.time',
            DB::raw("CONCAT('\t', rubber.truck_name) as truck_name"),
            'farms.name',
            'rubber.latex_type',
            'rubber.material_age',
            'rubber.fresh_weight',
            'rubber.drc_percentage',
            'rubber.dry_weight',
            'rubber.material_condition',
            'rubber.impurity_type',
            'curing_areas.code',
            'rubber.grade',
        )->join('farms', 'rubber.farm_id', '=', 'farms.id')
            ->join('curing_areas', 'rubber.receiving_place_id', '=', 'curing_areas.id');

        if ($this->startDate) {
            $query->whereDate(DB::raw("STR_TO_DATE(time_ve, '%d-%m-%Y %H:%i')"), $this->startDate);
        }
        if ($this->areaFilter) {
            $query->where('rubber.farm_id', $this->areaFilter);
        }
        $query->orderBy(DB::raw("DATE(STR_TO_DATE(time_di, '%d-%m-%Y %H:%i'))"), 'asc');
        $data = $query->get();
        $this->rowCount = $data->count();
        return $data;
    }

    public function headings(): array
    {
        return [
            ['C.R.C.K.2 APHIVATH'],
            ['CAOUTCHOUC CO., LTD'],
            ['NHÀ MÁY CHẾ BIẾN STOUNG'],
            ['THEO DÕI TIẾP NHẬN NGUYÊN LIỆU  CÔNG TY C.R.C.K.2  SẢN PHẨM CSR10,20'],
            [],
            [
                'Ngày/Tháng/Năm',
                'Thời gian tiếp nhận',
                'Số xe',
                'Nguồn nguyên liệu',
                'Chủng loại mủ',
                'Tuổi nguyên liệu(ngày)',
                'Khối lượng mủ tươi (kg)',
                'DRC (%)',
                'Quy khô (kg)',
                'Tình trạng nguyên liệu (1/2/3/4)',
                'Loại tạp chất bị lẫn',
                'Nơi tiếp nhận',
                'Phân hạng nguyên liệu',
                'Ký xác nhận',
            ],
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $sheet->mergeCells('A1:C1'); // CAOUTCHOUC CO., LTD
        $sheet->mergeCells('A2:C2'); // NHÀ MÁY CHẾ BIẾN STOUNG
        $sheet->mergeCells('A3:C3'); // THEO DÕI CÂN TRỌNG LƯỢNG MỦ NGUYÊN LIỆU
        $sheet->mergeCells('A4:N4'); // THEO DÕI CÂN TRỌNG LƯỢNG MỦ NGUYÊN LIỆU

        $sheet->getStyle('A1:A4')->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 14,
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ]);

        $sheet->getStyle('A1:N' . ($this->rowCount + 6))->getAlignment()->setWrapText(true);

        foreach (range('A', 'N') as $columnID) {
            $sheet->getColumnDimension($columnID)->setAutoSize(true);
        }

        $sheet->getStyle('A6:N6')->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 12,
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['argb' => '000000'],
                ],
            ],
        ]);

        $sheet->getStyle('A6:N' . ($this->rowCount + 6))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A6:N' . ($this->rowCount + 6))->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->getStyle('A6:N' . ($this->rowCount + 6))->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['argb' => '000000'],
                ],
            ],
        ]);

        $sheet->freezePane('A7');

        $Row = $this->rowCount + 9;
        $sheet->setCellValue('A' . $Row, 'Người lập biểu');
        $sheet->setCellValue('H' . $Row, 'Người phụ trách');

        $sheet->mergeCells('A' . $Row . ':C' . $Row); // Merge ô từ A tới C cho "Người lập biểu"
        $sheet->mergeCells('H' . $Row . ':H' . $Row); // Merge ô I cho "Người phụ trách"

        $sheet->setCellValue('A' . ($Row + 1), '(ký tên, ghi rõ họ tên)');
        $sheet->mergeCells('A' . ($Row + 1) . ':C' . ($Row + 1));
        $sheet->setCellValue('H' . ($Row + 1), '(ký tên, ghi rõ họ tên)');
        $sheet->mergeCells('H' . ($Row + 1) . ':H' . ($Row + 1));

        $sheet->getStyle('A' . $Row . ':H' . ($Row + 1))->applyFromArray([
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
            'font' => [
                'bold' => true,
            ]
        ]);

        return [];
    }
}

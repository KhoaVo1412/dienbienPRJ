<?php

namespace App\Exports;

use App\Models\Drum;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use Carbon\Carbon;

class DrumsExportHeat implements FromCollection, WithHeadings, WithStyles
{
    protected $date;
    protected $oven;

    // Thêm constructor để nhận $request date và oven
    public function __construct($date, $oven)
    {
        $this->date = $date;
        $this->oven = $oven;
    }

    public function collection()
    {
        return Drum::where('date', Carbon::parse($this->date)->format('Y-m-d'))  
                    ->where('oven', $this->oven)
                    ->select(
                        'date', 
                        'oven', 
                        'temp', 
                        'temp2', 
                        'name',
                        'heated_start', 
                        'time_to_dry',
                        'heated_end',
                        'id',
                        'note',
                        'time',
                    )
                    ->get()
                    ->map(function ($drum) {
                        return [
                            'id' => $drum->id,
                            'date' => Carbon::parse($drum->date)->format('d/m/Y'),
                            'oven' => $drum->oven,
                            'name' => $drum->name,
                            'heated_start' => Carbon::parse($drum->heated_start)->format('H:i:s'),
                            'heated_start_date' => Carbon::parse($drum->heated_start)->format('Y/m/d'),
                            'temp' => $drum->temp,
                            'temp2' => $drum->temp2,
                            'time_to_dry' => $drum->time_to_dry,
                            'heated_end' => $drum->heated_end ? Carbon::parse($drum->heated_end)->format('H:i:s') : "",
                            'heated_end_date' => $drum->heated_end ? Carbon::parse($drum->heated_end)->format('Y/m/d') : "",
                            'note' => $drum->note,
                            'time' => $drum->time,
                        ];
                    });
    }

    public function headings(): array
    {
        return [
            'ID',
            'Ngày tạo thùng',
            'Lò',
            'Thùng số',
            'Giờ vào lò',
            'Ngày vào lò',
            'Nhiệt độ 1',
            'Nhiệt độ 2',
            'Thời gian sấy',
            'Giờ ra lò',
            'Ngày ra lò',
            'Ghi chú',
            'Thời gian gia công hạt',
        ];
    }


    public function styles(Worksheet $sheet)
    {
        $sheet->getStyle('A2:G1000')->getAlignment()->setHorizontal('center')->setVertical('center');

        $sheet->mergeCells('O7:P15');

        $sheet->setCellValue('O7', 'THỜI GIAN RA LÒ, NGÀY RA LÒ VUI LÒNG NHẬP NGÀY THỰC TẾ, HỆ THỐNG SẼ TỰ ĐỘNG CHUYỂN VỀ GIỜ NHÀ MÁY');

        $sheet->getStyle('O7')->getAlignment()->setHorizontal('center')->setVertical('center');

        $sheet->getStyle('O7')->getFont()->setBold(true)
                                          ->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color(\PhpOffice\PhpSpreadsheet\Style\Color::COLOR_RED));

        $sheet->getStyle('A1:N1000')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        foreach (range('A', 'K') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }

        $sheet->getStyle('A1:N1000')->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);


    }
}
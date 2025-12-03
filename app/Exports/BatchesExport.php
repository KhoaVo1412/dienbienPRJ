<?php

namespace App\Exports;

use App\Models\Batch;
use Illuminate\Support\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;

use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class BatchesExport implements FromCollection, WithHeadings, WithStyles
{
    protected $batches;

    public function __construct($batches)
    {
        $this->batches = $batches;
    }
    public function collection()
    {
        return $this->batches->map(function ($batch) {
            return [
                'Ngày soạn mẫu' => Carbon::parse($batch->date)->format('d-m-Y'),
                'Mã PKN' => $batch->batch_code,
                'Mã lô nhà máy' => $batch->batch_code,
                'Nhà máy' => 'NHÀ MÁY CHẾ BIẾN MỦ STOUNG',
                'Nhà sản xuất' => $batch->company ? $batch->company->code : '',
                'Nguồn gốc' => $batch->from_farm,
                'Số phiếu nhà máy' => $batch->batch_number,
                'Ngày sx lô nhà máy' => Carbon::parse($batch->date)->format('d-m-Y'),
                'Hạng dự kiến' => $batch->expected_grade,
                'Số mẫu gửi' => $batch->sample_cut_number,
                'Ngày gửi mẫu' => Carbon::parse($batch->date)->format('d-m-Y'),
                'Khối lượng' => $batch->bale_count * 35,
                'Ghi chú' => '',
                'Dây chuyền' => $batch->link,
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Ngày soạn mẫu',
            'Mã PKN',
            'Mã lô nhà máy',
            'Nhà máy',
            'Nhà sản xuất',
            'Nguồn gốc',
            'Số phiếu nhà máy',
            'Ngày sx lô nhà máy',
            'Hạng dự kiến',
            'Số mẫu gửi',
            'Ngày gửi mẫu',
            'Khối lượng',
            'Ghi chú',
            'Dây chuyền',
        ];
    }
    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}

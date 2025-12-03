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

class DrumsExport implements FromCollection, WithHeadings, WithStyles
{
    /**
    * @return \Illuminate\Support\Collection
    */

    protected $date;
    protected $link;

    public function __construct($date, $link)
    {
        $this->date = $date;
        $this->link = $link;
        
    }
    public function collection()
    {
        return Drum::where('date', Carbon::parse($this->date)->format('Y-m-d'))  
                    ->where('link', $this->link)
                    ->select(
                        'id', 
                        'date', 
                        'name', 
                        'time',
                        'rolling_code', 
                        'thickness',
                        'trang_thai_com',
                        'impurity_removing', 
    
                    )
                    ->get()
                    ->map(function ($drum) {
                        return [
                            'id' => $drum->id,
                            'date' => $drum->date,
                            'name' => $drum->name,
                            'time' => $drum->time,
                            'rolling_code' => $drum->rolling_code,
                            'thickness' => $drum->thickness,
                            'trang_thai_com' => $drum->trang_thai_com,
                            'impurity_removing' => $drum->impurity_removing,
                            
                        ];
                    });
    }

    public function headings(): array
    {
        return [
            'ID',
            'Ngày',
            'Thùng số',
            'Giờ gia công',
            'Mã cán vắt',
            'Bề dày tờ mủ',
            'Trạng thái cốm',
            'Tạp chất loại bỏ',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $sheet->getStyle('A2:I1000')->getAlignment()->setHorizontal('center')->setVertical('center');
        foreach (range('A', 'I') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }


    }
}
<?php

namespace App\Http\Controllers\Admin;

use App\Exports\CvTtExport;
use App\Exports\GchTtExport;
use App\Exports\Gcn_TtExport;
use App\Exports\RlExport;
use App\Http\Controllers\Controller;
use App\Exports\RubberExport;
use App\Exports\TnTlExport;
use App\Models\Drum;
use App\Models\Farm;
use App\Models\Rolling;
use App\Models\Rubber;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class ExportExcelController extends Controller
{
    public function checkRubber(Request $request)
    {
        $selectedDate = $request->input('date');
        $formattedDate = Carbon::createFromFormat('Y-m-d', $selectedDate)->format('d/m/Y'); // Định dạng lại ngày

        $location = $request->input('location');

        if (in_array($location, range(1, 8))) {
            $templatePath = public_path('excelFiles/trạm cân logo.xlsx');
        } else {
            $templatePath = public_path('excelFiles/trạm cân no-logo.xlsx');
        }

        if (in_array($location, range(1, 8))) {
            $rubberData = Rubber::whereDate('date', $selectedDate)
                ->where('farm_id', $location)
                ->get();
        } else {
            $rubberData = Rubber::whereDate('date', $selectedDate)->get();
        }

        if ($rubberData->isEmpty()) {
            return back()->with('error', 'Không có dữ liệu cho ngày đã chọn.');
        }
        // $templatePath = public_path('excelFiles/trạm cân logo.xlsx');

        $spreadsheet = IOFactory::load($templatePath);
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setCellValue('C7', "Ngày/Date: " . $formattedDate);
        $sheet->mergeCells('C7:E7');

        $startRow = 18;
        $currentRow = $startRow;
        $styleArray = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['argb' => 'FF000000'], // Màu đen
                ],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ];
        $totalF = $totalG = 0;

        foreach ($rubberData as $index => $rubber) {
            $currentRow = $startRow + $index;
            $sheet->setCellValue('A' . $currentRow, $index + 1); // STT
            $sheet->setCellValue('B' . $currentRow, $rubber->package_code); // Mã số phiếu
            $sheet->setCellValue('C' . $currentRow, $rubber->latex_type); // Loại hàng hóa
            $sheet->setCellValue('D' . $currentRow, $rubber->tai_xe); // Tên lái xe
            $sheet->setCellValue('E' . $currentRow, $rubber->truck_name); // Biển số xe
            $sheet->setCellValue('F' . $currentRow, $rubber->khoi_luong_phieu); // Trọng lượng phiếu tờ (kg)
            $sheet->setCellValue('G' . $currentRow, $rubber->fresh_weight); // Trọng lượng trạm cân (kg)
            $sheet->setCellValue('H' . $currentRow, $rubber->drc_percentage); // DRC%
            $sheet->setCellValue('I' . $currentRow, $rubber->grade); // Chất lượng
            $sheet->setCellValue('J' . $currentRow, $rubber->note); // Ghi chú

            $totalF += $rubber->khoi_luong_phieu;
            $totalG += $rubber->fresh_weight;

            $sheet->getStyle('A' . $currentRow . ':J' . $currentRow)->applyFromArray($styleArray);
        }
        // Thêm dòng tổng cộng
        $totalRow = $currentRow + 1;
        $sheet->mergeCells('A' . $totalRow . ':B' . $totalRow);
        $sheet->setCellValue('A' . $totalRow, 'Tổng cộng');

        // Điền giá trị vào các cột F, G, và J
        $sheet->setCellValue('F' . $totalRow, $totalF);
        $sheet->setCellValue('G' . $totalRow, $totalG);

        $sheet->getStyle('A' . $totalRow . ':J' . $totalRow)->applyFromArray($styleArray);

        // Thêm ghi chú bên dưới
        $noteRow = $totalRow + 2;
        $sheet->setCellValue('A' . $noteRow, '(Bằng chữ/ In words: .............................................................)');
        $sheet->mergeCells('A' . $noteRow . ':J' . $noteRow);

        $sheet->getStyle('A' . $noteRow)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A' . $noteRow)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

        $sheet->setCellValue('A' . ($noteRow + 1), 'Ghi chú:');
        $sheet->mergeCells('A' . ($noteRow + 1) . ':J' . ($noteRow + 1));

        $sheet->getStyle('A' . ($noteRow + 1))
            ->getFont()
            ->getColor()
            ->setARGB(\PhpOffice\PhpSpreadsheet\Style\Color::COLOR_RED);

        $sheet->setCellValue('B' . ($noteRow + 2), 'Bảng tổng hợp kiểm tra khối lượng hàng cao su nguyên liệu được thống nhất và là cơ sở chuyển tiếp phần việc tiếp theo cho nhà máy chế biến thực biện công đoạn tiếp theo.
            Raw Rubber Inspection Sheet serving as the handover document for the processing plant to initiate the next production stage.');
        $sheet->mergeCells('B' . ($noteRow + 2) . ':J' . ($noteRow + 2));

        $sheet->setCellValue('B' . ($noteRow + 3), '(*) Trọng lượng phiếu trạm cân của bảng tổng hợp kiểm tra khối lượng hàng cao su nguyên liệu được tổng hợp từ phiếu cân xe.
            The data of this Raw Rubber Inspection Sheet is sourced from Weighbridge Receipt ');
        $sheet->mergeCells('B' . ($noteRow + 3) . ':J' . ($noteRow + 3));

        // foreach (range('A', 'J') as $column) {
        //     $sheet->getColumnDimension($column)->setAutoSize(true);
        // }

        return response()->streamDownload(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output'); // Ghi dữ liệu vào luồng xuất
        }, 'Kiem_Tra_Mu_' . $selectedDate . '.xlsx');
    }
    public function check_gch(Request $request)
    {
        $selectedDate = $request->input('dateFilterGiaconghat');
        $selectedLink = $request->input('linkFilterGiaconghat');

        if ($selectedDate) {
            $selectedDate = Carbon::createFromFormat('d-m-Y', $selectedDate)->format('Y-m-d');
        }
        $query = Drum::select(
            'drums.time', //time 
            'drums.date',
            'curing_areas.code as curing_area_code',  // date
            'farms.code as farm_code',                // Nguồn gốc
            'rubber_warehouses.date as rubber_warehouses_date',
            'drums.state',                 // Tinh trang nguyen lieu
            'drums.impurity_removing',        //Tap chat loai bo
            'drums.thickness',                 // Be day to mu
            'drums.trang_thai_com',       // Trạng thái cốm
            'drums.name', // Thung so
            'drums.supervisor' //nguoi giam sat
        )->join('rubber_warehouses', 'drums.rolling_code', '=', 'rubber_warehouses.id')
            ->join('curing_areas', 'rubber_warehouses.curing_area_id', '=', 'curing_areas.id')
            ->join('farms', 'curing_areas.farm_id', '=', 'farms.id');

        if ($selectedDate && $selectedLink) {
            $query->whereDate('drums.date', $selectedDate)
                ->where('drums.link', $selectedLink);
        } elseif ($selectedDate) {
            $query->whereDate('drums.date', $selectedDate);
        } elseif ($selectedLink) {
            $query->where('drums.link', $selectedLink);
        }
        // dd($selectedDate, $selectedLink);

        $query->orderBy('drums.heated_start', 'asc');
        $data = $query->get();
        if ($data->isEmpty()) {
            return back()->with('error', 'Không có dữ liệu cho ngày đã chọn.');
        }
        $templatePath = public_path('excelFiles/giaconghat.xlsx');
        $spreadsheet = IOFactory::load($templatePath);

        // Lấy sheet
        $sheet = $spreadsheet->getSheetByName('gia công hạt - tổ trưởng');
        if (!$sheet) {
            return back()->with('error', 'Không tìm thấy sheet trong file Excel.');
        }
        $sheet->setCellValue('A5', "Ngày: " . $selectedDate);

        $startRow = 9;
        $currentRow = $startRow;
        $styleArray = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['argb' => 'FF000000'], // Màu đen
                ],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ];

        foreach ($data as $drum) {
            // $formattedDate = $drum->heated_start ? Carbon::parse($drum->heated_start)->format('d/m/Y H:i:s') : '';
            $formattedDate = $drum->date ? Carbon::parse($drum->date)->format('d/m/Y') : '';
            $formattedRubberWarehouseDate = $drum->rubber_warehouses_date ? Carbon::parse($drum->rubber_warehouses_date)->format('d/m/Y') : '';

            $sheet->setCellValue('A' . $currentRow, $drum->time);
            $sheet->setCellValue('B' . $currentRow, $formattedDate);
            $sheet->setCellValue('C' . $currentRow, $drum->curing_area_code);
            $sheet->setCellValue('D' . $currentRow, $drum->farm_code);
            $sheet->setCellValue('E' . $currentRow, $formattedRubberWarehouseDate);
            $sheet->setCellValue('F' . $currentRow, $drum->state);
            $sheet->setCellValue('G' . $currentRow, $drum->impurity_removing);
            $sheet->setCellValue('H' . $currentRow, $drum->thickness);
            $sheet->setCellValue('I' . $currentRow, $drum->trang_thai_com);
            $sheet->setCellValue('J' . $currentRow, $drum->name);
            $sheet->setCellValue('K' . $currentRow, $drum->supervisor);

            $sheet->getStyle('A' . $currentRow . ':K' . $currentRow)->applyFromArray($styleArray);
            $currentRow++;
        }

        $totalRow = $currentRow;

        $noteRow = $totalRow + 1;
        $sheet->setCellValue('A' . $noteRow, 'Ghi chú: Cột (7): ghi bề dày tờ mủ qua máy cán cuối cùng trước khi vào máy cắt tinh');
        $sheet->mergeCells('A' . $noteRow . ':G' . $noteRow);

        $sheet->setCellValue('B' . ($noteRow + 2), 'Người lập biểu');
        $sheet->mergeCells('B' . ($noteRow + 2) . ':C' . ($noteRow + 2));

        $sheet->setCellValue('F' . ($noteRow + 2), 'Người phụ trách');
        $sheet->mergeCells('F' . ($noteRow + 2) . ':G' . ($noteRow + 2));

        foreach (range('A', 'K') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }
        $sheet->freezePane('A8');

        $filename = "Gia_Cong_Hat_";
        if ($selectedDate && $selectedLink) {
            $filename .= $selectedDate . '_DayChuyen_' . $selectedLink . '.xlsx';
        } elseif ($selectedDate) {
            $filename .= $selectedDate . '.xlsx';
        } elseif ($selectedLink) {
            $filename .= $selectedLink . '.xlsx';
        } else {
            $filename .= 'all.xlsx';
        }
        return response()->streamDownload(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        }, $filename);
    }
    public function check_gcn(Request $request)
    {
        $selectedDate = $request->input('dateFilterNhiet');
        $selectedLink = $request->input('linkFilterNhiet');
        // dd($selectedDate);

        if ($selectedDate && !empty($selectedDate)) {
            $selectedDate = Carbon::createFromFormat('d-m-Y', $selectedDate)->format('Y-m-d');
        }

        $query = Drum::select(
            'drums.time',
            'drums.heated_start',
            'drums.name',
            'drums.temp',
            'drums.temp2',
            'drums.time_to_dry',
            'drums.heated_end',
            'drums.validation',
            'curing_houses.code as curing_houses_code',
            'drums.state',
            'drums.note',
            'drums.supervisor',
        )
            ->join('curing_houses', 'drums.curing_house_id', '=', 'curing_houses.id');

        if ($selectedDate && $selectedLink) {
            $query->whereDate('drums.heated_start', $selectedDate)
                ->where('drums.link', $selectedLink);
        } elseif ($selectedDate) {
            $query->whereDate('drums.heated_start', $selectedDate);
        } elseif ($selectedLink) {
            $query->where('drums.link', $selectedLink);
        }

        $query->orderBy('drums.heated_start', 'asc');
        $data = $query->get();
        if ($data->isEmpty()) {
            return back()->with('error', 'Không có dữ liệu cho ngày đã chọn.');
        }
        $templatePath = public_path('excelFiles/giaconghat.xlsx');
        $spreadsheet = IOFactory::load($templatePath);

        // Lấy sheet
        $sheet = $spreadsheet->getSheetByName('gia công nhiệt -  tổ trưởng');
        if (!$sheet) {
            return back()->with('error', 'Không tìm thấy sheet trong file Excel.');
        }
        $sheet->setCellValue('A5', "Ngày: " . $selectedDate);

        $startRow = 8;
        $currentRow = $startRow;
        $styleArray = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['argb' => 'FF000000'], // Màu đen
                ],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ];

        foreach ($data as $drum) {
            $formattedDate = $drum->heated_start ? Carbon::parse($drum->heated_start)->format('d/m/Y') : '';
            $formattedDateEnd = $drum->heated_end ? Carbon::parse($drum->heated_end)->format('H:i:s') : '';

            $sheet->setCellValue('A' . $currentRow, $drum->time);
            $sheet->setCellValue('B' . $currentRow, $formattedDate);
            $sheet->setCellValue('C' . $currentRow, $drum->name);
            $sheet->setCellValue('D' . $currentRow, $drum->temp);
            $sheet->setCellValue('E' . $currentRow, $drum->temp2);
            $sheet->setCellValue('F' . $currentRow, $drum->time_to_dry);
            $sheet->setCellValue('G' . $currentRow, $formattedDateEnd);
            $sheet->setCellValue('H' . $currentRow, $drum->validation);
            $sheet->setCellValue('I' . $currentRow, $drum->curing_houses_code);
            $sheet->setCellValue('J' . $currentRow, $drum->state);
            $sheet->setCellValue('K' . $currentRow, $drum->note);
            $sheet->setCellValue('L' . $currentRow, $drum->supervisor);

            $sheet->getStyle('A' . $currentRow . ':L' . $currentRow)->applyFromArray($styleArray);
            $currentRow++;
        }
        $totalRow = $currentRow;

        $noteRow = $totalRow + 1;


        $sheet->setCellValue('B' . $noteRow, 'Người lập biểu');
        $sheet->mergeCells('B' . $noteRow . ':C' . $noteRow);

        $sheet->setCellValue('F' . $noteRow, 'Người phụ trách');
        $sheet->mergeCells('F' . $noteRow . ':G' . $noteRow);

        foreach (range('A', 'L') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }
        $sheet->freezePane('A7');

        $filename = "Gia_Cong_Nhiet_";
        if ($selectedDate && $selectedLink) {
            $filename .= $selectedDate . '_DayChuyen_' . $selectedLink . '.xlsx';
        } elseif ($selectedDate) {
            $filename .= $selectedDate . '.xlsx';
        } elseif ($selectedLink) {
            $filename .= $selectedLink . '.xlsx';
        } else {
            $filename .= 'all.xlsx';
        }
        return response()->streamDownload(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output'); // Ghi dữ liệu vào luồng xuất
        }, $filename);
    }
    public function check_rl(Request $request)
    {
        // dd(ini_get('memory_limit'));
        ini_set('memory_limit', '-1');
        $selectedDate = $request->input('min');
        $lineValue = $request->input('lineFilter');
        if ($selectedDate) {
            $selectedDate = Carbon::createFromFormat('d/m/Y', trim($selectedDate))->format('Y-m-d');
        }
        // $query = Drum::with('bale', 'batches')->where('date', $selectedDate);
        $query = Drum::with('bale', 'batches');

        if ($selectedDate && $lineValue) {
            $query->where('date', $selectedDate)
                ->where('link', $lineValue);
        } elseif ($selectedDate) {
            $query->where('date', $selectedDate);
        } elseif ($lineValue) {
            $query->where('link', $lineValue);
        }
        // dd($selectedDate, $lineValue);
        $data = $query->get();
        $templatePath = public_path('excelFiles/giaconghat.xlsx');
        $spreadsheet = IOFactory::load($templatePath);

        $sheet = $spreadsheet->getSheetByName('ra lò');
        if (!$sheet) {
            return back()->with('error', 'Không tìm thấy sheet trong file Excel.');
        }
        $sheet->setCellValue('A4', "Ngày: " . $selectedDate);

        $startRow = 8;
        $currentRow = $startRow;
        $styleArray = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['argb' => 'FF000000'],
                ],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ];

        foreach ($data as $drum) {
            $formattedDate = $drum->heated_date ? Carbon::parse($drum->heated_date)->format('d/m/Y') : '';

            $sheet->setCellValue('A' . $currentRow, $drum->time);
            $sheet->setCellValue('B' . $currentRow, $formattedDate);
            $sheet->setCellValue('C' . $currentRow, $drum->name);


            // Accessing bale properties with optional to handle possible null
            $sheet->setCellValue('D' . $currentRow, optional($drum->bale)->press_temperature);
            $sheet->setCellValue('E' . $currentRow, optional($drum->bale)->weight);
            $sheet->setCellValue(
                'F' . $currentRow,
                $drum->batches->isEmpty()
                    ? 'No Batches' : implode(', ', $drum->batches->map(function ($batch) {
                        return $batch->pivot->bale_count;
                    })->toArray())
            );
            $sheet->setCellValue('G' . $currentRow, optional($drum->bale)->cut_check);
            $sheet->setCellValue('H' . $currentRow, optional($drum->bale)->evaluation);

            $batchNumber = $drum->batches->isEmpty() ? '' : implode(', ', $drum->batches->map(function ($batch) {
                return $batch->batch_code;
            })->toArray());
            $expectedGrade = $drum->batches->isEmpty() ? '' : optional($drum->batches->first())->expected_grade;
            $sampleCutNumber = $drum->batches->isEmpty() ? '' : optional($drum->batches->first())->sample_cut_number;
            $packagingType = $drum->batches->isEmpty() ? '' : optional($drum->batches->first())->packaging_type;
            $warehouseCode = $drum->batches->isEmpty() ? '' : implode(', ', $drum->batches->map(function ($batch) {
                $batch->warehouse ? $batch->warehouse->code : '';
                // return $batch->warehouse->code;
            })->filter()->toArray());

            $sheet->setCellValue('I' . $currentRow, $expectedGrade);
            $sheet->setCellValue('J' . $currentRow, $batchNumber);
            $sheet->setCellValue('K' . $currentRow, $sampleCutNumber);
            $sheet->setCellValue('L' . $currentRow, $packagingType);
            $sheet->setCellValue('M' . $currentRow, $warehouseCode);
            $sheet->setCellValue('N' . $currentRow, $drum->supervisor);

            $sheet->getStyle('A' . $currentRow . ':N' . $currentRow)->applyFromArray($styleArray);
            $currentRow++;
        }

        $totalRow = $currentRow;
        $noteRow = $totalRow + 1;

        $sheet->setCellValue('B' . $noteRow, 'Người lập biểu');
        $sheet->mergeCells('B' . $noteRow . ':C' . $noteRow);
        $sheet->setCellValue('F' . $noteRow, 'Người phụ trách');
        $sheet->mergeCells('F' . $noteRow . ':G' . $noteRow);

        foreach (range('A', 'K') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }
        $sheet->freezePane('A7');

        $filename = 'Ra_Lo_';
        if ($selectedDate && $lineValue) {
            $filename .= $selectedDate . '_DayChuyen_' . $lineValue . '.xlsx';
        } elseif ($selectedDate) {
            $filename .= $selectedDate . '.xlsx';
        } elseif ($lineValue) {
            $filename .= 'DayChuyen_' . $lineValue . '.xlsx';
        } else {
            $filename .= 'all.xlsx';
        }
        return response()->streamDownload(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        }, $filename);
    }

    public function index()
    {
        $farms = Farm::all();

        return view('admin.exportExcel', compact('farms'));
    }
    //Cân xe
    public function export(Request $request)
    {
        $startDate = $request->start_date;
        $endDate = $request->end_date;
        $farm_cxql = $request->farm_cxql;

        if (isset($startDate) && isset($endDate) && isset($farm_cxql)) {
            $formattedStartDate = Carbon::createFromFormat('Y-m-d', $startDate)->format('d-m-Y');
            $formattedEndDate = Carbon::createFromFormat('Y-m-d', $endDate)->format('d-m-Y');
            $fileName = 'CanXe_QLCL_' . $formattedStartDate . '_den_' . $formattedEndDate . '.xlsx';
            if ($formattedStartDate === $formattedEndDate) {
                $fileName = 'CanXe_QLCL_' . $formattedStartDate . '.xlsx';
            } else {
                $fileName = 'CanXe_QLCL_' . $formattedStartDate . '_den_' . $formattedEndDate . '.xlsx';
            }
        } else {
            $fileName = 'CanXe_QLCL_All.xlsx';
        }

        return Excel::download(new RubberExport($startDate, $endDate, $farm_cxql), $fileName);
    }

    //Tiếp nhận trợ lý
    public function export_tntl(Request $request)
    {
        $start_date_tnnl = $request->start_date_tnnl;
        $end_date_tnnl = $request->end_date_tnnl;
        $farm_tnnl = $request->farm_tnnl;
        // dd($start_date_tnnl);
        // dd($farm_tnnl);

        $fm_startD_tnnl = $start_date_tnnl;
        $fm_endD_tnnl = $end_date_tnnl;

        if (isset($fm_startD_tnnl) && isset($fm_endD_tnnl) && isset($farm_tnnl)) {
            $fm_startD_tnnlStr = Carbon::parse($fm_startD_tnnl)->format('d-m-Y');
            $fm_endD_tnnlStr = Carbon::parse($fm_endD_tnnl)->format('d-m-Y');
            $fileName = ($fm_startD_tnnl === $fm_endD_tnnl)
                ? 'TNNL_' . $fm_startD_tnnlStr . '_' . $farm_tnnl . '.xlsx'
                : 'TNNL_' . $fm_startD_tnnlStr . '_den_' . $fm_endD_tnnlStr . '_' . $farm_tnnl . '.xlsx';
        } elseif (isset($fm_startD_tnnl) && isset($farm_tnnl)) {
            $fm_startD_tnnlStr = Carbon::parse($fm_startD_tnnl)->format('d-m-Y');
            $fileName = 'TNNL_' . $fm_startD_tnnlStr . '_' . $farm_tnnl . '.xlsx';
        } elseif (isset($fm_startD_tnnl)) {
            $fm_startD_tnnlStr = Carbon::parse($fm_startD_tnnl)->format('d-m-Y');
            $fileName = 'TNNL_' . $fm_startD_tnnlStr . '.xlsx';
        } elseif (isset($farm_tnnl)) {
            $fileName = 'TNNL_' . $farm_tnnl . '.xlsx';
        } else {
            $fileName = 'TNNL_All.xlsx';
        }
        return Excel::download(new TnTlExport($fm_startD_tnnl, $fm_endD_tnnl, $farm_tnnl), $fileName);
    }

    //Cán vắt
    public function export_cvtt(Request $request)
    {
        $area  = $request->areaCanvat;
        $start = $request->start_date_cv;   // form thường d/m/Y
        $end   = $request->end_date_cv;     // form thường d/m/Y

        // 1) Chuẩn hoá ngày cho QUERY (Y-m-d) – KHÔNG dùng Carbon::parse cho d/m/Y
        $startDb = $this->toDbDate($start); // Y-m-d hoặc null
        $endDb   = $this->toDbDate($end);   // Y-m-d hoặc null

        // 2) Chuẩn hoá ngày cho TÊN FILE (d-m-Y) – CŨNG KHÔNG dùng parse()
        $startName = $this->toNameDate($start ?: $startDb);
        $endName   = $this->toNameDate($end   ?: $endDb);

        // 3) Đặt tên file
        if ($startName && $endName && $area) {
            $fileName = ($startDb === $endDb)
                ? "CanVat_{$startName}_{$area}.xlsx"
                : "CanVat_{$startName}_den_{$endName}_{$area}.xlsx";
        } elseif ($startName && $area) {
            $fileName = "CanVat_{$startName}_{$area}.xlsx";
        } elseif ($startName) {
            $fileName = "CanVat_{$startName}.xlsx";
        } elseif ($area) {
            $fileName = "CanVat_{$area}.xlsx";
        } else {
            $fileName = "CanVat_All.xlsx";
        }

        // 4) Truyền Y-m-d vào Export
        return Excel::download(new CvTtExport($startDb, $endDb, $area), $fileName);
    }

    // ===== Helpers =====
    private function toDbDate(?string $v): ?string
    {
        if (!$v) return null;
        $v = trim($v);

        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $v)) {
            return $v; // Y-m-d sẵn
        }
        if (preg_match('/^\d{2}\/\d{2}\/\d{4}$/', $v)) {
            return Carbon::createFromFormat('d/m/Y', $v)->format('Y-m-d');
        }
        if (preg_match('/^\d{2}-\d{2}-\d{4}$/', $v)) {
            return Carbon::createFromFormat('d-m-Y', $v)->format('Y-m-d');
        }
        // fallback (an toàn, không bắt buộc)
        try {
            return Carbon::parse($v)->format('Y-m-d');
        } catch (\Throwable $e) {
            return null;
        }
    }

    private function toNameDate(?string $v): ?string
    {
        if (!$v) return null;
        $v = trim($v);

        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $v)) {
            return Carbon::createFromFormat('Y-m-d', $v)->format('d-m-Y');
        }
        if (preg_match('/^\d{2}\/\d{2}\/\d{4}$/', $v)) {
            return Carbon::createFromFormat('d/m/Y', $v)->format('d-m-Y');
        }
        if (preg_match('/^\d{2}-\d{2}-\d{4}$/', $v)) {
            return $v; // đã dạng tên file
        }
        try {
            return Carbon::parse($v)->format('d-m-Y');
        } catch (\Throwable $e) {
            return null;
        }
    }
    // public function export_cvtt(Request $request)
    // {
    //     $start_date_cv = $request->start_date_cv;
    //     $end_date_cv = $request->end_date_cv;
    //     $areaCanvat = $request->areaCanvat;

    //     $formattedStartDate = $start_date_cv;
    //     $formattedEndDate = $end_date_cv;

    //     if (isset($formattedStartDate) && isset($formattedEndDate) && isset($areaCanvat)) {
    //         $formattedStartDateStr = Carbon::parse($formattedStartDate)->format('d-m-Y');
    //         $formattedEndDateStr = Carbon::parse($formattedEndDate)->format('d-m-Y');
    //         $fileName = ($formattedStartDate === $formattedEndDate)
    //             ? 'CanVat_' . $formattedStartDateStr . '_' . $areaCanvat . '.xlsx'
    //             : 'CanVat_' . $formattedStartDateStr . '_den_' . $formattedEndDateStr . '_' . $areaCanvat . '.xlsx';
    //     } elseif (isset($formattedStartDate) && isset($areaCanvat)) {
    //         $formattedStartDateStr = Carbon::parse($formattedStartDate)->format('d-m-Y');
    //         $fileName = 'CanVat_' . $formattedStartDateStr . '_' . $areaCanvat . '.xlsx';
    //     } elseif (isset($formattedStartDate)) {
    //         $formattedStartDateStr = Carbon::parse($formattedStartDate)->format('d-m-Y');
    //         $fileName = 'CanVat_' . $formattedStartDateStr . '.xlsx';
    //     } elseif (isset($areaCanvat)) {
    //         $fileName = 'CanVat_' . $areaCanvat . '.xlsx';
    //     } else {
    //         $fileName = 'CanVat_All.xlsx';
    //     }

    //     return Excel::download(new CvTtExport($formattedStartDate, $formattedEndDate, $areaCanvat), $fileName);
    // }


    //Gia công hạt
    public function export_gchtt(Request $request)
    {
        $start_date_gch = $request->start_date_gch;
        $end_date_gch = $request->end_date_gch;
        $daychuyen_gch = $request->daychuyen_gch;
        $query = Drum::select(
            'drums.time', //time 
            'drums.date',
            'curing_areas.code as curing_area_code',  // date
            'farms.code as farm_code',                // Nguồn gốc
            'rubber_warehouses.date as rubber_warehouses_date',
            'drums.state',                 // Tinh trang nguyen lieu
            'drums.impurity_removing',        //Tap chat loai bo
            'drums.thickness',                 // Be day to mu
            'drums.trang_thai_com',       // Trạng thái cốm
            'drums.name', // Thung so
            'drums.supervisor' //nguoi giam sat
        )->join('rubber_warehouses', 'drums.rolling_code', '=', 'rubber_warehouses.id')
            ->join('curing_areas', 'rubber_warehouses.curing_area_id', '=', 'curing_areas.id')
            ->join('farms', 'curing_areas.farm_id', '=', 'farms.id');

        if ($start_date_gch && $end_date_gch) {
            $query->where('drums.link', $daychuyen_gch)
                ->whereBetween('drums.date', [$start_date_gch, $end_date_gch]);
        } elseif ($start_date_gch) {
            $query->where('drums.link', $daychuyen_gch)
                ->whereDate('drums.date', $start_date_gch);
        } elseif ($end_date_gch) {
            $query->where('drums.link', $daychuyen_gch)
                ->whereDate('drums.date', $end_date_gch);
        }

        $query->orderBy('drums.id', 'asc');
        $data = $query->get();
        if ($data->isEmpty()) {
            return back()->with('error', 'Không có dữ liệu cho ngày đã chọn.');
        }
        $templatePath = public_path('excelFiles/giaconghat.xlsx');
        $spreadsheet = IOFactory::load($templatePath);

        $sheet = $spreadsheet->getSheetByName('gia công hạt - tổ trưởng');
        if (!$sheet) {
            return back()->with('error', 'Không tìm thấy sheet trong file Excel.');
        }
        $sheet->setCellValue('A5', "Ngày: " . $start_date_gch);

        $startRow = 9;
        $currentRow = $startRow;
        $styleArray = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['argb' => 'FF000000'],
                ],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ];

        foreach ($data as $drum) {
            // $formattedDate = $drum->heated_start ? Carbon::parse($drum->heated_start)->format('d/m/Y H:i:s') : '';
            $formattedDate = $drum->date ? Carbon::parse($drum->date)->format('d/m/Y') : '';
            $formattedRubberWarehouseDate = $drum->rubber_warehouses_date ? Carbon::parse($drum->rubber_warehouses_date)->format('d/m/Y') : '';

            $sheet->setCellValue('A' . $currentRow, $drum->time);
            $sheet->setCellValue('B' . $currentRow, $formattedDate);
            $sheet->setCellValue('C' . $currentRow, $drum->curing_area_code);
            $sheet->setCellValue('D' . $currentRow, $drum->farm_code);
            $sheet->setCellValue('E' . $currentRow, $formattedRubberWarehouseDate);
            $sheet->setCellValue('F' . $currentRow, $drum->state);
            $sheet->setCellValue('G' . $currentRow, $drum->impurity_removing);
            $sheet->setCellValue('H' . $currentRow, $drum->thickness);
            $sheet->setCellValue('I' . $currentRow, $drum->trang_thai_com);
            $sheet->setCellValue('J' . $currentRow, $drum->name);
            $sheet->setCellValue('K' . $currentRow, $drum->supervisor);

            $sheet->getStyle('A' . $currentRow . ':K' . $currentRow)->applyFromArray($styleArray);
            $currentRow++;
        }

        $totalRow = $currentRow;

        $noteRow = $totalRow + 1;
        $sheet->setCellValue('A' . $noteRow, 'Ghi chú: Cột (7): ghi bề dày tờ mủ qua máy cán cuối cùng trước khi vào máy cắt tinh');
        $sheet->mergeCells('A' . $noteRow . ':G' . $noteRow);

        $sheet->setCellValue('B' . ($noteRow + 2), 'Người lập biểu');
        $sheet->mergeCells('B' . ($noteRow + 2) . ':C' . ($noteRow + 2));

        $sheet->setCellValue('F' . ($noteRow + 2), 'Người phụ trách');
        $sheet->mergeCells('F' . ($noteRow + 2) . ':G' . ($noteRow + 2));

        foreach (range('A', 'K') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }
        $sheet->freezePane('A8');

        $filename = "Gia_Cong_Hat_";
        if ($start_date_gch && $daychuyen_gch && $end_date_gch) {
            $filename .= $start_date_gch . '_Den_' . $end_date_gch . '_DayChuyen_' . $daychuyen_gch . '.xlsx';
        } elseif ($start_date_gch && $daychuyen_gch) {
            $filename .= $start_date_gch . '_DayChuyen_' . $daychuyen_gch . '.xlsx';
        } elseif ($start_date_gch) {
            $filename .= $start_date_gch . '.xlsx';
        } elseif ($daychuyen_gch) {
            $filename .= $daychuyen_gch . '.xlsx';
        } else {
            $filename .= 'all.xlsx';
        }
        return response()->streamDownload(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        }, $filename);
    }

    //Gia công nhiệt
    public function export_gcntt(Request $request)
    {
        $start_date_gcn = $request->start_date_gcn;
        $end_date_gcn = $request->end_date_gcn;
        $daychuyen_gcn = $request->daychuyen_gcn;

        $query = Drum::select(
            'drums.time',
            'drums.heated_start',
            'drums.heated_date',
            'drums.name',
            'drums.temp',
            'drums.temp2',
            'drums.time_to_dry',
            'drums.heated_end',
            'drums.validation',
            'curing_houses.code as curing_houses_code',
            'drums.state',
            'drums.note',
            'drums.supervisor',
        )
            ->join('curing_houses', 'drums.curing_house_id', '=', 'curing_houses.id');

        if ($start_date_gcn && $end_date_gcn) {
            $query->whereBetween('drums.date', [
                Carbon::parse($start_date_gcn)->startOfDay(),
                Carbon::parse($end_date_gcn)->endOfDay(),
            ])->where('drums.link', $daychuyen_gcn);
        } elseif ($start_date_gcn) {
            $query->where('drums.link', $daychuyen_gcn)
                ->whereDate('drums.date', $start_date_gcn);
        } elseif ($end_date_gcn) {
            $query->where('drums.link', $daychuyen_gcn)
                ->whereDate('drums.date', $end_date_gcn);
        }

        $query->orderBy('drums.heated_start', 'asc');
        $data = $query->get();
        if ($data->isEmpty()) {
            return back()->with('error', 'Không có dữ liệu cho ngày đã chọn.');
        }
        $templatePath = public_path('excelFiles/giaconghat.xlsx');
        $spreadsheet = IOFactory::load($templatePath);

        // Lấy sheet
        $sheet = $spreadsheet->getSheetByName('gia công nhiệt -  tổ trưởng');
        if (!$sheet) {
            return back()->with('error', 'Không tìm thấy sheet trong file Excel.');
        }
        $sheet->setCellValue('A5', "Ngày: " . $start_date_gcn);

        $startRow = 8;
        $currentRow = $startRow;
        $styleArray = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['argb' => 'FF000000'], // Màu đen
                ],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ];

        foreach ($data as $drum) {
            $checkdate  = Carbon::parse($drum->heated_start)->copy();
            $time = $checkdate->copy()->subMinutes(390);
            $originalDate = $checkdate->copy()->startOfDay();


            if ($time->startOfDay()->lt($originalDate)) {
                $checkdate = $checkdate->subDay()->format('Y-m-d H:i:s');
            }

            $formattedDate = $checkdate ? Carbon::parse($checkdate)->format('d/m/Y') : '';
            // $formattedDate = $drum->heated_start ? Carbon::parse($drum->heated_start)->format('d/m/Y') : '';
            $formattedTime = $drum->heated_start ? Carbon::parse($drum->heated_start)->format('H:i:s') : '';

            $formattedDateEnd = $drum->heated_end ? Carbon::parse($drum->heated_end)->format('H:i:s') : '';


            $sheet->setCellValue('A' . $currentRow, $formattedDate);
            $sheet->setCellValue('B' . $currentRow, $formattedTime);
            $sheet->setCellValue('C' . $currentRow, $drum->name);
            $sheet->setCellValue('D' . $currentRow, $drum->temp);
            $sheet->setCellValue('E' . $currentRow, $drum->temp2);
            $sheet->setCellValue('F' . $currentRow, $drum->time_to_dry);
            $sheet->setCellValue('G' . $currentRow, $formattedDateEnd);
            $sheet->setCellValue('H' . $currentRow, $drum->heated_date ? Carbon::parse($drum->heated_date)->format('d/m/Y') : "");
            $sheet->setCellValue('I' . $currentRow, $drum->validation);
            $sheet->setCellValue('J' . $currentRow, $drum->curing_houses_code);
            $sheet->setCellValue('K' . $currentRow, $drum->state);
            $sheet->setCellValue('L' . $currentRow, $drum->note);
            $sheet->setCellValue('M' . $currentRow, $drum->supervisor);

            $sheet->getStyle('A' . $currentRow . ':M' . $currentRow)->applyFromArray($styleArray);
            $currentRow++;
        }
        $totalRow = $currentRow;

        $noteRow = $totalRow + 1;

        $sheet->setCellValue('B' . $noteRow, 'Người lập biểu');
        $sheet->mergeCells('B' . $noteRow . ':C' . $noteRow);

        $sheet->setCellValue('F' . $noteRow, 'Người phụ trách');
        $sheet->mergeCells('F' . $noteRow . ':G' . $noteRow);

        foreach (range('A', 'M') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }
        $sheet->freezePane('A7');

        $filename = "Gia_Cong_Nhiet_";
        if ($start_date_gcn && $daychuyen_gcn && $end_date_gcn) {
            $filename .= $start_date_gcn . '_Den_' . $end_date_gcn . '_DayChuyen_' . $daychuyen_gcn . '.xlsx';
        } elseif ($start_date_gcn && $daychuyen_gcn) {
            $filename .= $start_date_gcn . '_DayChuyen_' . $daychuyen_gcn . '.xlsx';
        } elseif ($start_date_gcn) {
            $filename .= $start_date_gcn . '.xlsx';
        } elseif ($daychuyen_gcn) {
            $filename .= $daychuyen_gcn . '.xlsx';
        } else {
            $filename .= 'all.xlsx';
        }
        return response()->streamDownload(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        }, $filename);
    }

    //Ra lò 
    public function export_rl(Request $request)
    {
        ini_set('memory_limit', '-1');
        $start_date_rl = $request->start_date_rl;
        $end_date_rl = $request->end_date_rl;
        $daychuyen_rl = $request->daychuyen_rl;
        $query = Drum::with('bale', 'batches');

        if ($start_date_rl && $end_date_rl) {
            $query->whereBetween('date', [Carbon::parse($start_date_rl), Carbon::parse($end_date_rl)])
                ->where('link', $daychuyen_rl);
        } elseif ($start_date_rl) {
            $query->whereDate('date', '=', Carbon::parse($start_date_rl))
                ->where('link', $daychuyen_rl);
        } elseif ($end_date_rl) {
            $query->whereDate('date', '=', Carbon::parse($end_date_rl))
                ->where('link', $daychuyen_rl);
        }

        $query->orderBy('heated_end', 'asc');

        $data = $query->get()->filter(function ($drum) use ($start_date_rl, $end_date_rl) {
            return Carbon::parse($drum->date)->between($start_date_rl, $end_date_rl);
        });
        $templatePath = public_path('excelFiles/giaconghat.xlsx');
        $spreadsheet = IOFactory::load($templatePath);

        $sheet = $spreadsheet->getSheetByName('ra lò');
        if (!$sheet) {
            return back()->with('error', 'Không tìm thấy sheet trong file Excel.');
        }
        $sheet->setCellValue('A4', "Ngày: " . $start_date_rl);

        $startRow = 8;
        $currentRow = $startRow;
        $styleArray = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['argb' => 'FF000000'],
                ],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ];

        foreach ($data as $drum) {
            $checkdate  = $drum->heated_end ? Carbon::parse($drum->heated_end)->copy() : "";
            $time = $checkdate ? $checkdate->copy()->subMinutes(390) : "";
            $originalDate = $checkdate ? $checkdate->copy()->startOfDay() : "";


            if ($checkdate) {
                if ($time->startOfDay()->lt($originalDate)) {
                    $checkdate = $checkdate->subDay()->format('Y-m-d H:i:s');
                }
            }

            $formattedDate = $checkdate ? Carbon::parse($checkdate)->format('d/m/Y') : '';
            $formattedEnd = $drum->heated_end ? Carbon::parse($drum->heated_end)->format('H:i:s') : '';

            $sheet->setCellValue('A' . $currentRow, $formattedEnd);
            $sheet->setCellValue('B' . $currentRow, $formattedDate);
            $sheet->setCellValue('C' . $currentRow, $drum->name);

            $sheet->setCellValue('D' . $currentRow, optional($drum->bale)->press_temperature);
            $sheet->setCellValue('E' . $currentRow, optional($drum->bale)->weight);
            $sheet->setCellValue(
                'F' . $currentRow,
                $drum->batches->isEmpty()
                    ? 'No Batches' : implode(', ', $drum->batches->map(function ($batch) {
                        return $batch->pivot->bale_count;
                    })->toArray())
            );
            $sheet->setCellValue('G' . $currentRow, optional($drum->bale)->cut_check);
            $sheet->setCellValue('H' . $currentRow, optional($drum->bale)->evaluation);

            $batchNumber = $drum->batches->isEmpty() ? '' : implode(', ', $drum->batches->map(function ($batch) {
                return $batch->batch_code;
            })->toArray());
            $expectedGrade = $drum->batches->isEmpty() ? '' : optional($drum->batches->first())->expected_grade;
            $sampleCutNumber = $drum->batches->isEmpty() ? '' : optional($drum->batches->first())->sample_cut_number;
            $packagingType = $drum->batches->isEmpty() ? '' : optional($drum->batches->first())->packaging_type;
            $warehouseCode = $drum->batches->isEmpty() ? '' : implode(', ', $drum->batches->map(function ($batch) {
                $batch->warehouse ? $batch->warehouse->code : '';
                // return $batch->warehouse->code;
            })->filter()->toArray());

            $sheet->setCellValue('I' . $currentRow, $expectedGrade);
            $sheet->setCellValue('J' . $currentRow, $batchNumber);
            $sheet->setCellValue('K' . $currentRow, $sampleCutNumber);
            $sheet->setCellValue('L' . $currentRow, $packagingType);
            $sheet->setCellValue('M' . $currentRow, $warehouseCode);
            $sheet->setCellValue('N' . $currentRow, $drum->supervisor);

            $sheet->getStyle('A' . $currentRow . ':N' . $currentRow)->applyFromArray($styleArray);
            $currentRow++;
        }

        $totalRow = $currentRow;
        $noteRow = $totalRow + 1;

        $sheet->setCellValue('B' . $noteRow, 'Người lập biểu');
        $sheet->mergeCells('B' . $noteRow . ':C' . $noteRow);
        $sheet->setCellValue('F' . $noteRow, 'Người phụ trách');
        $sheet->mergeCells('F' . $noteRow . ':G' . $noteRow);

        foreach (range('A', 'K') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }
        $sheet->freezePane('A7');

        $filename = 'Ra_Lo_';
        if ($start_date_rl && $daychuyen_rl && $end_date_rl) {
            $filename .= $start_date_rl . '_Den_' . $end_date_rl . '_DayChuyen_' . $daychuyen_rl . '.xlsx';
        } elseif ($start_date_rl && $daychuyen_rl) {
            $filename .= $start_date_rl . '_DayChuyen_' . $daychuyen_rl . '.xlsx';
        } elseif ($start_date_rl) {
            $filename .= $start_date_rl . '.xlsx';
        } elseif ($daychuyen_rl) {
            $filename .= 'DayChuyen_' . $daychuyen_rl . '.xlsx';
        } else {
            $filename .= 'all.xlsx';
        }
        return response()->streamDownload(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        }, $filename);
    }

    public function export_bc(Request $request)
    {
        $start_date_bc = $request->input('start_date_bc');
        $month_bc = date('m', strtotime($start_date_bc));
        $year_bc = date('Y', strtotime($start_date_bc));
        // Đường dẫn đến file Excel
        $filePath = storage_path('app/public/báo cáo trạm cân.xlsx');
        // Load file Excel
        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($filePath);
        $sheet = $spreadsheet->getActiveSheet();


        try {
            $start_date_display = Carbon::createFromFormat('Y-m-d', $start_date_bc)->format('d-m-Y');
        } catch (\Exception $e) {
            $start_date_display = $start_date_bc;
        }
        $sheet->setCellValue('E5', $start_date_display);


        // NÔNG TRƯỜNG 1
        $totalFreshWeightFarm1 = Rubber::where('farm_id', 1)
            ->where('input_status', 1)
            ->where('latex_type', '!=', 'Rubber tree lace')
            ->whereDate('date', $start_date_bc)
            ->sum('fresh_weight');
        $drcFarm1 = Rubber::where('farm_id', 1)
            ->where('input_status', 1)
            ->where('latex_type', '!=', 'Rubber tree lace')
            ->whereDate('date', $start_date_bc)
            ->value('drc_percentage');
        $dryWeightFarm1 = ($totalFreshWeightFarm1 * $drcFarm1) / 100;
        $totalFreshWeightLatexTypeFarm1 = Rubber::where('latex_type', 'Rubber tree lace')
            ->where('farm_id', '=', 1)
            ->where('input_status', 1)
            ->whereDate('date', $start_date_bc)
            ->sum('fresh_weight');

        $drcLatexTypeFarm1 = Rubber::where('latex_type', 'Rubber tree lace')
            ->where('farm_id', '=', 1)
            ->whereDate('date', $start_date_bc)
            ->value('drc_percentage');
        $dryWeightLatexTypeFarm1 = ($totalFreshWeightLatexTypeFarm1 * $drcLatexTypeFarm1) / 100;

        $sheet->setCellValue('C10', $totalFreshWeightFarm1);  // Tổng fresh_weight cho NÔNG TRƯỜNG 1
        $sheet->setCellValue('D10', $drcFarm1);              // DRC% cho NÔNG TRƯỜNG 1
        $sheet->setCellValue('E10', $dryWeightFarm1);        // Quy khô cho NÔNG TRƯỜNG 1 (fresh_weight * DRC%)
        $sheet->setCellValue('G10', $totalFreshWeightLatexTypeFarm1);  // Tổng fresh_weight cho MỦ DÂY
        $sheet->setCellValue('H10', $drcLatexTypeFarm1);               // DRC% cho MỦ DÂY
        $sheet->setCellValue('I10', $dryWeightLatexTypeFarm1);         // Quy khô cho MỦ DÂY (fresh_weight * DRC%)
        // Nông trường 2
        $totalFreshWeightFarm2 = Rubber::where('farm_id', 2)
            ->where('latex_type', '!=', 'Rubber tree lace')
            ->where('input_status', 1)
            ->whereDate('date', $start_date_bc)
            ->sum('fresh_weight');
        $drcFarm2 = Rubber::where('farm_id', 2)
            ->where('input_status', 1)
            ->where('latex_type', '!=', 'Rubber tree lace')
            ->whereDate('date', $start_date_bc)
            ->value('drc_percentage');
        $dryWeightFarm2 = ($totalFreshWeightFarm2 * $drcFarm2) / 100;
        $totalFreshWeightLatexTypeFarm2 = Rubber::where('latex_type', 'Rubber tree lace')
            ->where('input_status', 1)
            ->where('farm_id', '=', 2)
            ->whereDate('date', $start_date_bc)
            ->sum('fresh_weight');
        $drcLatexTypeFarm2 = Rubber::where('latex_type', 'Rubber tree lace')
            ->where('farm_id', '=', 2)
            ->whereDate('date', $start_date_bc)
            ->value('drc_percentage');
        $dryWeightLatexTypeFarm2 = ($totalFreshWeightLatexTypeFarm2 * $drcLatexTypeFarm2) / 100;
        $sheet->setCellValue('C11', $totalFreshWeightFarm2);  // Tổng fresh_weight cho NÔNG TRƯỜNG 2
        $sheet->setCellValue('D11', $drcFarm2);              // DRC% cho NÔNG TRƯỜNG 2
        $sheet->setCellValue('E11', $dryWeightFarm2);        // Quy khô cho NÔNG TRƯỜNG 2 (fresh_weight * DRC%)
        $sheet->setCellValue('G11', $totalFreshWeightLatexTypeFarm2);  // Tổng fresh_weight cho MỦ DÂY
        $sheet->setCellValue('H11', $drcLatexTypeFarm2);               // DRC% cho MỦ DÂY
        $sheet->setCellValue('I11', $dryWeightLatexTypeFarm2);         // Quy khô cho MỦ DÂY (fresh_weight * DRC%)
        // NÔNG TRƯỜNG 3
        $totalFreshWeightFarm3 = Rubber::where('farm_id', 3)
            ->where('latex_type', '!=', 'Rubber tree lace')
            ->where('input_status', 1)
            ->whereDate('date', $start_date_bc)
            ->sum('fresh_weight');
        $drcFarm3 = Rubber::where('farm_id', 3)
            ->where('input_status', 1)
            ->where('latex_type', '!=', 'Rubber tree lace')
            ->whereDate('date', $start_date_bc)
            ->value('drc_percentage');
        $dryWeightFarm3 = ($totalFreshWeightFarm3 * $drcFarm3) / 100;
        $totalFreshWeightLatexTypeFarm3 = Rubber::where('latex_type', 'Rubber tree lace')
            ->where('input_status', 1)
            ->where('farm_id', '=', 3)
            ->whereDate('date', $start_date_bc)
            ->sum('fresh_weight');
        $drcLatexTypeFarm3 = Rubber::where('latex_type', 'Rubber tree lace')
            ->where('farm_id', '=', 3)
            ->whereDate('date', $start_date_bc)
            ->value('drc_percentage');
        $dryWeightLatexTypeFarm3 = ($totalFreshWeightLatexTypeFarm3 * $drcLatexTypeFarm3) / 100;
        $sheet->setCellValue('C12', $totalFreshWeightFarm3);  // Tổng fresh_weight cho NÔNG TRƯỜNG 3
        $sheet->setCellValue('D12', $drcFarm3);              // DRC% cho NÔNG TRƯỜNG 3
        $sheet->setCellValue('E12', $dryWeightFarm3);        // Quy khô cho NÔNG TRƯỜNG 3 (fresh_weight * DRC%)
        $sheet->setCellValue('G12', $totalFreshWeightLatexTypeFarm3);  // Tổng fresh_weight cho MỦ DÂY
        $sheet->setCellValue('H12', $drcLatexTypeFarm3);               // DRC% cho MỦ DÂY
        $sheet->setCellValue('I12', $dryWeightLatexTypeFarm3);         // Quy khô cho MỦ DÂY (fresh_weight * DRC%)
        // NÔNG TRƯỜNG 6
        $totalFreshWeightFarm6 = Rubber::where('farm_id', 6)
            ->where('latex_type', '!=', 'Rubber tree lace')
            ->where('input_status', 1)
            ->whereDate('date', $start_date_bc)
            ->sum('fresh_weight');
        $drcFarm6 = Rubber::where('farm_id', 6)
            ->where('input_status', 1)
            ->where('latex_type', '!=', 'Rubber tree lace')
            ->whereDate('date', $start_date_bc)
            ->value('drc_percentage');
        $dryWeightFarm6 = ($totalFreshWeightFarm6 * $drcFarm6) / 100;
        $totalFreshWeightLatexTypeFarm6 = Rubber::where('latex_type', 'Rubber tree lace')
            ->where('input_status', 1)
            ->where('farm_id', '=', 6)
            ->whereDate('date', $start_date_bc)
            ->sum('fresh_weight');
        $drcLatexTypeFarm6 = Rubber::where('latex_type', 'Rubber tree lace')
            ->where('farm_id', '=', 6)
            ->whereDate('date', $start_date_bc)
            ->value('drc_percentage');
        $dryWeightLatexTypeFarm6 = ($totalFreshWeightLatexTypeFarm6 * $drcLatexTypeFarm6) / 100;
        $sheet->setCellValue('C13', $totalFreshWeightFarm6);  // Tổng fresh_weight cho NÔNG TRƯỜNG 6
        $sheet->setCellValue('D13', $drcFarm6);              // DRC% cho NÔNG TRƯỜNG 6
        $sheet->setCellValue('E13', $dryWeightFarm6);        // Quy khô cho NÔNG TRƯỜNG 6 (fresh_weight * DRC%)
        $sheet->setCellValue('G13', $totalFreshWeightLatexTypeFarm6);  // Tổng fresh_weight cho MỦ DÂY
        $sheet->setCellValue('H13', $drcLatexTypeFarm6);               // DRC% cho MỦ DÂY
        $sheet->setCellValue('I13', $dryWeightLatexTypeFarm6);         // Quy khô cho MỦ DÂY (fresh_weight * DRC%)
        // NÔNG TRƯỜNG 4
        $totalFreshWeightFarm4 = Rubber::where('farm_id', 4)
            ->where('latex_type', '!=', 'Rubber tree lace')
            ->where('input_status', 1)
            ->whereDate('date', $start_date_bc)
            ->sum('fresh_weight');
        $drcFarm4 = Rubber::where('farm_id', 4)
            ->where('input_status', 1)
            ->where('latex_type', '!=', 'Rubber tree lace')
            ->whereDate('date', $start_date_bc)
            ->value('drc_percentage');
        $dryWeightFarm4 = ($totalFreshWeightFarm4 * $drcFarm4) / 100;
        $totalFreshWeightLatexTypeFarm4 = Rubber::where('latex_type', 'Rubber tree lace')
            ->where('input_status', 1)
            ->where('farm_id', '=', 4)
            ->whereDate('date', $start_date_bc)
            ->sum('fresh_weight');
        $drcLatexTypeFarm4 = Rubber::where('latex_type', 'Rubber tree lace')
            ->where('farm_id', '=', 4)
            ->whereDate('date', $start_date_bc)
            ->value('drc_percentage');
        $dryWeightLatexTypeFarm4 = ($totalFreshWeightLatexTypeFarm4 * $drcLatexTypeFarm4) / 100;
        $sheet->setCellValue('C15', $totalFreshWeightFarm4);  // Tổng fresh_weight cho NÔNG TRƯỜNG 4
        $sheet->setCellValue('D15', $drcFarm4);              // DRC% cho NÔNG TRƯỜNG 4
        $sheet->setCellValue('E15', $dryWeightFarm4);        // Quy khô cho NÔNG TRƯỜNG 4 (fresh_weight * DRC%)
        $sheet->setCellValue('G15', $totalFreshWeightLatexTypeFarm4);  // Tổng fresh_weight cho MỦ DÂY
        $sheet->setCellValue('H15', $drcLatexTypeFarm4);               // DRC% cho MỦ DÂY
        $sheet->setCellValue('I15', $dryWeightLatexTypeFarm4);         // Quy khô cho MỦ DÂY (fresh_weight * DRC%)

        // NÔNG TRƯỜNG 5
        $totalFreshWeightFarm5 = Rubber::where('farm_id', 5)
            ->where('latex_type', '!=', 'Rubber tree lace')
            ->where('input_status', 1)
            ->whereDate('date', $start_date_bc)
            ->sum('fresh_weight');
        $drcFarm5 = Rubber::where('farm_id', 5)
            ->where('input_status', 1)
            ->where('latex_type', '!=', 'Rubber tree lace')
            ->whereDate('date', $start_date_bc)
            ->value('drc_percentage');
        $dryWeightFarm5 = ($totalFreshWeightFarm5 * $drcFarm5) / 100;
        $totalFreshWeightLatexTypeFarm5 = Rubber::where('latex_type', 'Rubber tree lace')
            ->where('input_status', 1)
            ->where('farm_id', '=', 5)
            ->whereDate('date', $start_date_bc)
            ->sum('fresh_weight');
        $drcLatexTypeFarm5 = Rubber::where('latex_type', 'Rubber tree lace')
            ->where('farm_id', '=', 5)
            ->whereDate('date', $start_date_bc)
            ->value('drc_percentage');
        $dryWeightLatexTypeFarm5 = ($totalFreshWeightLatexTypeFarm5 * $drcLatexTypeFarm5) / 100;
        $sheet->setCellValue('C16', $totalFreshWeightFarm5);  // Tổng fresh_weight cho NÔNG TRƯỜNG 5
        $sheet->setCellValue('D16', $drcFarm5);              // DRC% cho NÔNG TRƯỜNG 5
        $sheet->setCellValue('E16', $dryWeightFarm5);        // Quy khô cho NÔNG TRƯỜNG 5 (fresh_weight * DRC%)
        $sheet->setCellValue('G16', $totalFreshWeightLatexTypeFarm5);  // Tổng fresh_weight cho MỦ DÂY
        $sheet->setCellValue('H16', $drcLatexTypeFarm5);               // DRC% cho MỦ DÂY
        $sheet->setCellValue('I16', $dryWeightLatexTypeFarm5);         // Quy khô cho MỦ DÂY (fresh_weight * DRC%)
        // NÔNG TRƯỜNG 7
        $totalFreshWeightFarm7 = Rubber::where('farm_id', 7)
            ->where('latex_type', '!=', 'Rubber tree lace')
            ->where('input_status', 1)
            ->whereDate('date', $start_date_bc)
            ->sum('fresh_weight');
        $drcFarm7 = Rubber::where('farm_id', 7)
            ->where('input_status', 1)
            ->where('latex_type', '!=', 'Rubber tree lace')
            ->whereDate('date', $start_date_bc)
            ->value('drc_percentage');
        $dryWeightFarm7 = ($totalFreshWeightFarm7 * $drcFarm7) / 100;
        $totalFreshWeightLatexTypeFarm7 = Rubber::where('latex_type', 'Rubber tree lace')
            ->where('input_status', 1)
            ->where('farm_id', '=', 7)
            ->whereDate('date', $start_date_bc)
            ->sum('fresh_weight');
        $drcLatexTypeFarm7 = Rubber::where('latex_type', 'Rubber tree lace')
            ->where('farm_id', '=', 7)
            ->whereDate('date', $start_date_bc)
            ->value('drc_percentage');
        $dryWeightLatexTypeFarm7 = ($totalFreshWeightLatexTypeFarm7 * $drcLatexTypeFarm7) / 100;
        $sheet->setCellValue('C17', $totalFreshWeightFarm7);  // Tổng fresh_weight cho NÔNG TRƯỜNG 7
        $sheet->setCellValue('D17', $drcFarm7);              // DRC% cho NÔNG TRƯỜNG 7
        $sheet->setCellValue('E17', $dryWeightFarm7);        // Quy khô cho NÔNG TRƯỜNG 7 (fresh_weight * DRC%)
        $sheet->setCellValue('G17', $totalFreshWeightLatexTypeFarm7);  // Tổng fresh_weight cho MỦ DÂY
        $sheet->setCellValue('H17', $drcLatexTypeFarm7);               // DRC% cho MỦ DÂY
        $sheet->setCellValue('I17', $dryWeightLatexTypeFarm7);         // Quy khô cho MỦ DÂY (fresh_weight * DRC%)

        // NÔNG TRƯỜNG 8
        $totalFreshWeightFarm8 = Rubber::where('farm_id', 8)
            ->where('latex_type', '!=', 'Rubber tree lace')
            ->where('input_status', 1)
            ->whereDate('date', $start_date_bc)
            ->sum('fresh_weight');
        $drcFarm8 = Rubber::where('farm_id', 8)
            ->where('input_status', 1)
            ->where('latex_type', '!=', 'Rubber tree lace')
            ->whereDate('date', $start_date_bc)
            ->value('drc_percentage');
        $dryWeightFarm8 = ($totalFreshWeightFarm8 * $drcFarm8) / 100;
        $totalFreshWeightLatexTypeFarm8 = Rubber::where('latex_type', 'Rubber tree lace')
            ->where('input_status', 1)
            ->where('farm_id', '=', 8)
            ->whereDate('date', $start_date_bc)
            ->sum('fresh_weight');
        $drcLatexTypeFarm8 = Rubber::where('latex_type', 'Rubber tree lace')
            ->where('farm_id', '=', 8)
            ->whereDate('date', $start_date_bc)
            ->value('drc_percentage');
        $dryWeightLatexTypeFarm8 = ($totalFreshWeightLatexTypeFarm8 * $drcLatexTypeFarm8);
        $sheet->setCellValue('C18', $totalFreshWeightFarm8);  // Tổng fresh_weight cho NÔNG TRƯỜNG 8
        $sheet->setCellValue('D18', $drcFarm8);              // DRC% cho NÔNG TRƯỜNG 8
        $sheet->setCellValue('E18', $dryWeightFarm8);        // Quy khô cho NÔNG TRƯỜNG 8 (fresh_weight * DRC%)
        $sheet->setCellValue('G18', $totalFreshWeightLatexTypeFarm8);  // Tổng fresh_weight cho MỦ DÂY
        $sheet->setCellValue('H18', $drcLatexTypeFarm8);               // DRC% cho MỦ DÂY
        $sheet->setCellValue('I18', $dryWeightLatexTypeFarm8);         // Quy khô cho MỦ DÂY (fresh_weight * DRC%)
        $totalFreshWeightTNSR = Rubber::where('farm_id', 10)
            ->where('input_status', 1)
            ->whereDate('date', $start_date_bc)
            ->sum('fresh_weight');
        $drcTNSR = Rubber::where('farm_id', 10)
            ->where('input_status', 1)
            ->whereDate('date', $start_date_bc)
            ->value('drc_percentage');
        $sheet->setCellValue('C23', $totalFreshWeightTNSR);
        $sheet->setCellValue('E23', $drcTNSR);

        //Month NT1
        $totalFreshWeightFarm1Month = Rubber::where('farm_id', 1)
            ->where('input_status', 1)
            ->where('latex_type', '!=', 'Rubber tree lace')
            ->whereMonth('date', $month_bc)
            ->whereYear('date', $year_bc)
            ->sum('fresh_weight');

        $totalFreshWeightLatexTypeFarm1Month = Rubber::where('latex_type', 'Rubber tree lace')
            ->where('farm_id', '=', 1)
            ->where('input_status', 1)
            ->whereMonth('date', $month_bc)
            ->whereYear('date', $year_bc)
            ->sum('fresh_weight');
        $sheet->setCellValue('C29', $totalFreshWeightFarm1Month);
        $sheet->setCellValue('C41', $totalFreshWeightLatexTypeFarm1Month);
        //Month NT2
        $totalFreshWeightFarm2Month = Rubber::where('farm_id', 2)
            ->where('input_status', 1)
            ->where('latex_type', '!=', 'Rubber tree lace')
            ->whereMonth('date', $month_bc)
            ->whereYear('date', $year_bc)
            ->sum('fresh_weight');

        $totalFreshWeightLatexTypeFarm2Month = Rubber::where('latex_type', 'Rubber tree lace')
            ->where('farm_id', '=', 2)
            ->where('input_status', 1)
            ->whereMonth('date', $month_bc)
            ->whereYear('date', $year_bc)
            ->sum('fresh_weight');
        $sheet->setCellValue('C30', $totalFreshWeightFarm2Month);
        $sheet->setCellValue('C42', $totalFreshWeightLatexTypeFarm2Month);
        //Month3
        $totalFreshWeightFarm3Month = Rubber::where('farm_id', 3)
            ->where('input_status', 1)
            ->where('latex_type', '!=', 'Rubber tree lace')
            ->whereMonth('date', $month_bc)
            ->whereYear('date', $year_bc)
            ->sum('fresh_weight');

        $totalFreshWeightLatexTypeFarm3Month = Rubber::where('latex_type', 'Rubber tree lace')
            ->where('farm_id', '=', 3)
            ->where('input_status', 1)
            ->whereMonth('date', $month_bc)
            ->whereYear('date', $year_bc)
            ->sum('fresh_weight');
        $sheet->setCellValue('C31', $totalFreshWeightFarm3Month);
        $sheet->setCellValue('C43', $totalFreshWeightLatexTypeFarm3Month);
        //Month6
        $totalFreshWeightFarm6Month = Rubber::where('farm_id', 6)
            ->where('input_status', 1)
            ->where('latex_type', '!=', 'Rubber tree lace')
            ->whereMonth('date', $month_bc)
            ->whereYear('date', $year_bc)
            ->sum('fresh_weight');

        $totalFreshWeightLatexTypeFarm6Month = Rubber::where('latex_type', 'Rubber tree lace')
            ->where('farm_id', '=', 6)
            ->where('input_status', 1)
            ->whereMonth('date', $month_bc)
            ->whereYear('date', $year_bc)
            ->sum('fresh_weight');
        $sheet->setCellValue('C32', $totalFreshWeightFarm6Month);
        $sheet->setCellValue('C44', $totalFreshWeightLatexTypeFarm6Month);
        //Month4
        $totalFreshWeightFarm4Month = Rubber::where('farm_id', 4)
            ->where('input_status', 1)
            ->where('latex_type', '!=', 'Rubber tree lace')
            ->whereMonth('date', $month_bc)
            ->whereYear('date', $year_bc)
            ->sum('fresh_weight');

        $totalFreshWeightLatexTypeFarm4Month = Rubber::where('latex_type', 'Rubber tree lace')
            ->where('farm_id', '=', 4)
            ->where('input_status', 1)
            ->whereMonth('date', $month_bc)
            ->whereYear('date', $year_bc)
            ->sum('fresh_weight');
        $sheet->setCellValue('C34', $totalFreshWeightFarm4Month);
        $sheet->setCellValue('C46', $totalFreshWeightLatexTypeFarm4Month);
        //Month5
        $totalFreshWeightFarm5Month = Rubber::where('farm_id', 5)
            ->where('input_status', 1)
            ->where('latex_type', '!=', 'Rubber tree lace')
            ->whereMonth('date', $month_bc)
            ->whereYear('date', $year_bc)
            ->sum('fresh_weight');

        $totalFreshWeightLatexTypeFarm5Month = Rubber::where('latex_type', 'Rubber tree lace')
            ->where('farm_id', '=', 5)
            ->where('input_status', 1)
            ->whereMonth('date', $month_bc)
            ->whereYear('date', $year_bc)
            ->sum('fresh_weight');
        $sheet->setCellValue('C35', $totalFreshWeightFarm5Month);
        $sheet->setCellValue('C47', $totalFreshWeightLatexTypeFarm5Month);
        //Month7
        $totalFreshWeightFarm7Month = Rubber::where('farm_id', 7)
            ->where('input_status', 1)
            ->where('latex_type', '!=', 'Rubber tree lace')
            ->whereMonth('date', $month_bc)
            ->whereYear('date', $year_bc)
            ->sum('fresh_weight');

        $totalFreshWeightLatexTypeFarm7Month = Rubber::where('latex_type', 'Rubber tree lace')
            ->where('farm_id', '=', 7)
            ->where('input_status', 1)
            ->whereMonth('date', $month_bc)
            ->whereYear('date', $year_bc)
            ->sum('fresh_weight');
        $sheet->setCellValue('C36', $totalFreshWeightFarm7Month);
        $sheet->setCellValue('C48', $totalFreshWeightLatexTypeFarm7Month);
        //Month8
        $totalFreshWeightFarm8Month = Rubber::where('farm_id', 8)
            ->where('input_status', 1)
            ->where('latex_type', '!=', 'Rubber tree lace')
            ->whereMonth('date', $month_bc)
            ->whereYear('date', $year_bc)
            ->sum('fresh_weight');

        $totalFreshWeightLatexTypeFarm8Month = Rubber::where('latex_type', 'Rubber tree lace')
            ->where('farm_id', '=', 8)
            ->where('input_status', 1)
            ->whereMonth('date', $month_bc)
            ->whereYear('date', $year_bc)
            ->sum('fresh_weight');
        $sheet->setCellValue('C37', $totalFreshWeightFarm8Month);
        $sheet->setCellValue('C49', $totalFreshWeightLatexTypeFarm8Month);

        // Tạo file Excel mới với tên khác, không ghi đè lên file gốc
        $fileName = 'Báo_Cáo_Trạm Cân_' . $start_date_bc . '.xlsx';
        $tempFilePath = tempnam(sys_get_temp_dir(), $fileName);
        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        $writer->save($tempFilePath);

        // Trả file về cho người dùng tải xuống và xóa file tạm sau khi tải
        return response()->download($tempFilePath, $fileName)->deleteFileAfterSend(true);

        // $writer = new Xlsx($spreadsheet);
        // $writer->save(storage_path('app/public/excel/' . $fileName));
        // // Trả file về cho người dùng tải xuống
        // return response()->download(storage_path('app/public/excel/' . $fileName));
    }

    public function exportBU(Request $request)
    {

        // dd($request->all());


        if (in_array($request->farm, range(1, 8))) {
            $templatePath = public_path('/excelFiles/BU_TEM.xlsx');
        } else {
            $templatePath = public_path('/excelFiles/BU.xlsx');
        }



        $mappings = [
            1 => ['c9' => 'NLNT1', 'c_farm' => 1],
            2 => ['c9' => 'NLNT2', 'c_farm' => 2],
            3 => ['c9' => 'NLNT3', 'c_farm' => 3],
            4 => ['c9' => 'NLNT4', 'c_farm' => 4],
            5 => ['c9' => 'NLNT5', 'c_farm' => 5],
            6 => ['c9' => 'NLNT6', 'c_farm' => 6],
            7 => ['c9' => 'NLNT7', 'c_farm' => 7],
            8 => ['c9' => 'NLNT8', 'c_farm' => 8],
            9 => ['c9' => 'NLTNSR', 'c_farm' => 'TNSI'],
            10 => ['c9' => 'NLTM', 'c_farm' => "OTHER"],

        ];

        $farm = Farm::where('id', $request->farm)->first();

        // $spreadsheet = IOFactory::load($templatePath);
        // $sheet = $spreadsheet->getActiveSheet();
        // $sheet->setCellValue('C8', "BU" . Carbon::now()->format('ymd'));
        // $sheet->setCellValue('C9', $mappings[$request->farm]['c9']);
        // $sheet->setCellValue('D10', in_array($request->farm, range(1, 8)) ? "Farm " . $mappings[$request->farm]['c_farm'] : $mappings[$request->farm]['c_farm']);
        // $sheet->setCellValue('G8',  !empty($request->to_date) ? \Carbon\Carbon::parse($request->from_date)->format('Y/m/d') .  "-" . \Carbon\Carbon::parse($request->to_date)->format('Y/m/d') : \Carbon\Carbon::parse($request->from_date)->format('Y/m/d'));
        // $sheet->setCellValue('G9', "");


        // $canvats = null;


        // if ($request->from_date && $request->to_date) {
        //     $canvats = Rolling::whereBetween('date', [$request->from_date, $request->to_date])->where('curing_house_id', $request->farm)->get();
        // } elseif ($request->from_date) {
        //     $canvats = Rolling::where('date', $request->from_date)->where('curing_house_id', $request->farm)->get();
        // }

        $spreadsheet = IOFactory::load($templatePath);
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setCellValue('C8', "BU" . Carbon::now()->format('ymd'));
        $sheet->setCellValue('C9', $mappings[$request->farm]['c9']);
        $sheet->setCellValue(
            'D10',
            in_array($request->farm, range(1, 8))
                ? "Farm " . $mappings[$request->farm]['c_farm']
                : $mappings[$request->farm]['c_farm']
        );

        $sheet->setCellValue('G9', "");

        $canvats = null;
        if ($request->from_date && $request->to_date) {
            $canvats = Rolling::whereBetween('date', [$request->from_date, $request->to_date])
                ->where('curing_house_id', $request->farm)->get();
        } elseif ($request->from_date) {
            $canvats = Rolling::where('date', $request->from_date)
                ->where('curing_house_id', $request->farm)->get();
        }

        if ($canvats && $canvats->count() > 0) {
            $min = $canvats->min('date');
            $max = $canvats->max('date');

            $minFmt = \Carbon\Carbon::parse($min)->format('Y/m/d');
            $maxFmt = \Carbon\Carbon::parse($max)->format('Y/m/d');

            $sheet->setCellValue('G8', $minFmt === $maxFmt ? $minFmt : ($minFmt . '-' . $maxFmt));
        } else {
            $fallback = '';
            if (!empty($request->from_date)) {
                $fallback = \Carbon\Carbon::parse($request->from_date)->format('Y/m/d');
                if (!empty($request->to_date)) {
                    $fallback .= '-' . \Carbon\Carbon::parse($request->to_date)->format('Y/m/d');
                }
            }
            $sheet->setCellValue('G8', $fallback);
        }
        // dd($canvats);

        $startRow = 13;
        $stt = 0;
        $currentRow = $startRow;
        $styleArray = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['argb' => 'FF000000'],
                ],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ];


        foreach ($canvats as $canvat) {
            $rubbers = $canvat->rubbers()->get();
            // dd($canvat->drums()->first());
            foreach ($rubbers as $item) {
                // $currentRow = $startRow + $index;
                $sheet->setCellValue('A' . $currentRow, $stt + 1);
                $sheet->setCellValue('B' . $currentRow, \Carbon\Carbon::parse($canvat->date)->format('d/m/Y'));
                $sheet->setCellValue('C' . $currentRow, $mappings[$request->farm]['c_farm']);
                $sheet->setCellValue('D' . $currentRow, $item->package_code);
                $sheet->setCellValue('E' . $currentRow, $canvat->location);
                $sheet->mergeCells('F' . $currentRow . ':G' . $currentRow);
                $sheet->getStyle('A' . $currentRow . ':G' . $currentRow)->applyFromArray($styleArray);


                $currentRow++;
                $stt++;
            }
        }

        return response()->streamDownload(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        }, 'phieu_theo_doi_bai_u' . '.xlsx');
    }
    // public function exportBU(Request $request)
    // {
    //     $farmId = (int) $request->farm;

    //     // Chọn template theo farm
    //     $templatePath = in_array($farmId, range(1, 8), true)
    //         ? public_path('/excelFiles/BU_TEM.xlsx')
    //         : public_path('/excelFiles/BU.xlsx');

    //     // Map hiển thị
    //     $mappings = [
    //         1 => ['c9' => 'NLNT1', 'c_farm' => 1],
    //         2 => ['c9' => 'NLNT2', 'c_farm' => 2],
    //         3 => ['c9' => 'NLNT3', 'c_farm' => 3],
    //         4 => ['c9' => 'NLNT4', 'c_farm' => 4],
    //         5 => ['c9' => 'NLNT5', 'c_farm' => 5],
    //         6 => ['c9' => 'NLNT6', 'c_farm' => 6],
    //         7 => ['c9' => 'NLNT7', 'c_farm' => 7],
    //         8 => ['c9' => 'NLNT8', 'c_farm' => 8],
    //         9 => ['c9' => 'NLTNSR', 'c_farm' => 'TNSI'],
    //         10 => ['c9' => 'NLTM', 'c_farm' => 'OTHER'],
    //     ];

    //     if (!isset($mappings[$farmId])) {
    //         abort(400, 'Farm không hợp lệ.');
    //     }

    //     // Xây query 1 lần để tái dùng
    //     $query = Rolling::query()->where('curing_house_id', $farmId);
    //     if ($request->filled('from_date') && $request->filled('to_date')) {
    //         $query->whereBetween('date', [$request->from_date, $request->to_date]);
    //     } elseif ($request->filled('from_date')) {
    //         $query->whereDate('date', $request->from_date);
    //     }

    //     // Lấy dữ liệu (eager load rubbers để tránh N+1)
    //     $canvats = $query->with('rubbers')->get();

    //     // Tính min/max date trực tiếp từ DB theo cùng điều kiện query
    //     $minDate = (clone $query)->min('date');
    //     $maxDate = (clone $query)->max('date');

    //     // Chuẩn bị text cho ô G8
    //     $g8 = '';
    //     if ($minDate && $maxDate) {
    //         $minFmt = \Carbon\Carbon::parse($minDate)->format('Y/m/d');
    //         $maxFmt = \Carbon\Carbon::parse($maxDate)->format('Y/m/d');
    //         $g8 = ($minFmt === $maxFmt) ? $minFmt : ($minFmt . '-' . $maxFmt);
    //     } else {
    //         // Fallback nếu không có bản ghi
    //         $fromFmt = $request->filled('from_date') ? \Carbon\Carbon::parse($request->from_date)->format('Y/m/d') : null;
    //         $toFmt   = $request->filled('to_date')   ? \Carbon\Carbon::parse($request->to_date)->format('Y/m/d')   : null;
    //         $g8 = $fromFmt && $toFmt ? "$fromFmt-$toFmt" : ($fromFmt ?? $toFmt ?? '');
    //     }

    //     // Mở template và set header
    //     $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($templatePath);
    //     $sheet = $spreadsheet->getActiveSheet();
    //     $sheet->setCellValue('C8', 'BU' . \Carbon\Carbon::now()->format('ymd'));
    //     $sheet->setCellValue('C9', $mappings[$farmId]['c9']);
    //     $sheet->setCellValue('D10', in_array($farmId, range(1, 8), true) ? ('Farm ' . $mappings[$farmId]['c_farm']) : $mappings[$farmId]['c_farm']);
    //     $sheet->setCellValue('G8', $g8); // <-- ngày cán vắt đầu–cuối theo dữ liệu thực
    //     $sheet->setCellValue('G9', '');

    //     // Style chung cho từng dòng dữ liệu
    //     $styleArray = [
    //         'borders' => [
    //             'allBorders' => [
    //                 'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
    //                 'color' => ['argb' => 'FF000000'],
    //             ],
    //         ],
    //         'alignment' => [
    //             'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
    //             'vertical'   => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
    //         ],
    //     ];

    //     // Đổ dữ liệu
    //     $startRow   = 13;
    //     $currentRow = $startRow;
    //     $stt        = 0;

    //     foreach ($canvats as $canvat) {
    //         $rubbers = $canvat->rubbers ?? collect();
    //         foreach ($rubbers as $item) {
    //             $sheet->setCellValue('A' . $currentRow, $stt + 1);
    //             $sheet->setCellValue('B' . $currentRow, \Carbon\Carbon::parse($canvat->date)->format('d/m/Y')); // ngày cán vắt
    //             $sheet->setCellValue('C' . $currentRow, $mappings[$farmId]['c_farm']);
    //             $sheet->setCellValue('D' . $currentRow, $item->package_code);
    //             $sheet->setCellValue('E' . $currentRow, $canvat->location);
    //             $sheet->mergeCells('F' . $currentRow . ':G' . $currentRow);

    //             $sheet->getStyle('A' . $currentRow . ':G' . $currentRow)->applyFromArray($styleArray);

    //             $currentRow++;
    //             $stt++;
    //         }
    //     }

    //     // Xuất file
    //     return response()->streamDownload(function () use ($spreadsheet) {
    //         $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
    //         $writer->save('php://output');
    //     }, 'phieu_theo_doi_bai_u.xlsx');
    // }
}

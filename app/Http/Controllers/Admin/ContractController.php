<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Contract;
use App\Models\ContractType;
use App\Models\Customer;
use App\Models\Batch;
use App\Models\Shipment;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;


use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter; 
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;

use PhpOffice\PhpSpreadsheet\IOFactory;
class ContractController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $contracts = Contract::where('supplier', 'BHCK')->get();
        if (Gate::allows('admin') || Gate::allows('contractBHCK') ) {
            return view('admin.contract.BHCK.index', compact('contracts'));
        } else {
            abort(403, 'Bạn không có quyền truy cập.');
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $types = ContractType::all();
        
        $customers = Customer::where('company', 'BHCK')->get();

        if (Gate::allows('admin') || Gate::allows('contractBHCK') ) {
            return view('admin.contract.BHCK.create', compact('types', 'customers'));
        } else {
            abort(403, 'Bạn không có quyền truy cập.');
        }
        
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        // dd();

        $data = $request->except('thang_giao_hang');

        $contract = new Contract;
        $contract->fill($data);
        
        $contract->supplier = 'BHCK';


       
        if ($request->has('thang_giao_hang')) {
            $contract->thang_giao_hang = implode(',', $request->thang_giao_hang); 
        }

        if ($request->hasFile('file_scan_pdf')) {
            $file = $request->file('file_scan_pdf');
            $destinationPath = public_path('sub-contracts');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move($destinationPath, $filename);
            $contract->file_scan_pdf = 'sub-contracts/' . $filename;
        }

        $contract->save();
        
        return redirect()->route('contract.index')->with('success', 'Tạo hợp đồng thành công!');
    }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {

        $user = auth::user();

        $types = ContractType::all();
        $customers = Customer::where('company', 'BHCK')->get();

        
        $contract = Contract::findOrFail($id);

        $subContracts = Contract::where('sub', 1)->where('hd_goc_so', $contract->contract_number)->get();
        
        // dd($subContracts);

        if (Gate::allows('admin') || Gate::allows('contractBHCK') ) {
            return view('admin.contract.BHCK.edit', compact('types', 'customers', 'contract', 'subContracts'));
        } else {
            abort(403, 'Bạn không có quyền truy cập.');
        }
    }

    /**
     * Update the specified resource in storage.
     */
    
    public function update(Request $request, string $id)
    {
        
        $contract = Contract::findOrFail($id);
        $contract->fill($request->all());

        if ($request->has('thang_giao_hang')) {
            $contract->thang_giao_hang = implode(',', $request->thang_giao_hang); 
        }

        if ($request->hasFile('file_scan_pdf')) {
            $file = $request->file('file_scan_pdf');
            $destinationPath = public_path('sub-contracts');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move($destinationPath, $filename);
            $contract->file_scan_pdf = 'sub-contracts/' . $filename;
        }
        $contract->save();

       
        $currentTotalAmount = $contract->shipments->sum('so_luong'); 
        $newTotalAmount = 0;

        
        if ($request->delivery_date) {
            foreach ($request->delivery_date as $delivery) {
                $newTotalAmount += $delivery['amount']; 
            }

            
            if (($currentTotalAmount + $newTotalAmount) > $request->count_contract) {
                return redirect()->back()->with(['exceed_count' => 'Tổng số lượng giao hàng vượt quá số lượng hợp đồng.']);
            }


            foreach ($request->delivery_date as $delivery) {
                $shipment = new Shipment;
                $shipment->ma_xuat = $delivery['shipping_order']; 
                $shipment->loai_hang = $delivery['type']; 
                $shipment->so_luong = $delivery['amount']; 
                $shipment->so_hop_dong = $delivery['so_hop_dong'];
                $shipment->contract_id = $contract->id;

                
                if (isset($delivery['file']) && $delivery['file'] instanceof \Illuminate\Http\UploadedFile) {
                    $file = $delivery['file'];
                    $fileName = time() . '_' . $file->getClientOriginalName(); 
                    $file->move(public_path('contract_orders'), $fileName);
                    // $shipment->file_path = 'contract_orders/' . $fileName; 
                    $shipment->pdf = $fileName;
                }

                $shipment->ngay_xuat = $delivery['shipment_date'];
                $shipment->ngay_dong_cont = $delivery['closing_date'];
                $shipment->ngay_nhan_hang = $delivery['receiving_date'];
                $shipment->save();
            }
        }

        return redirect()->back()->with('success', 'Cập nhật hợp đồng thành công!');
    }

    public function getContractInfo($id)
    {
        $contract = Contract::find($id);
        if ($contract) {
            return response()->json($contract);
        } else {
            return response()->json(['error' => 'Contract not found'], 404);
        }
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $item = Contract::findOrFail($id);

        if($item) {
            $item->delete();
        }

        return redirect()->route('contract.index')->with('delete_success', 'Xóa thành công' );
    }

    public function shipment_destroy(string $id)
    {
        $item = Shipment::findOrFail($id);

        if($item) {
            $item->delete();
        }

        return redirect()->back()->with('delete_success', 'Xóa thành công' );
    }

    public function updateStatus(Request $request)
    {
        $contract = Contract::find($request->id);
        if ($contract) {
            $contract->trang_thai = $request->trang_thai;
            $contract->save();
            
            return response()->json(['message' => 'Cập nhật trạng thái thành công!']);
        }

        return response()->json(['message' => 'Hợp đồng không tồn tại!'], 404);
    }

    public function getSubContracts(Request $request)
    {
        $contract = Contract::findOrFail($request->contract_id);
        
        $subContracts = $contract->subContracts()->get(); 

        return response()->json([
            'contract' => $contract->contract_number,
            'subcontracts' => $subContracts,
        ]);
    }

    public function getContracts(Request $request)
    {

        $contractCode = $request->query('code');

        // dd($contractCode);


        $contract = Contract::findOrFail($contractCode);


        if (!$contract) {
            return response()->json(['message' => 'Contract not found'], 404);
        }

        $contract_list = Contract::where('hd_goc_so', $contract->contract_number)
                                ->get();   



        return response()->json([
            'contract' => $contract, 
            'contract_list' => $contract_list
        ]);
    }

    public function exportDDS(Request $request)
    {
        $shipment = Shipment::findOrFail($request->ship);
        $items = json_decode($shipment->lo_hang, true); 
        if (empty($items)) {
            return response()->json(['error' => 'No items found'], 404);
        }


        $templatePath = public_path('excelFiles/dds.xlsx');


        $spreadsheet = IOFactory::load($templatePath);


        $templateSheet = $spreadsheet->getSheet(0);

        
        $spreadsheet->removeSheetByIndex(0);

        function convertPolygonsToMultiPolygon($polygons, $properties = [])
        {
            $multiPolygon = [
                "type" => "FeatureCollection",
                "features" => [
                    [
                        "type" => "Feature",
                        "geometry" => [
                            "type" => "MultiPolygon",
                            "coordinates" => [],
                        ],
                        "properties" => $properties,
                    ],
                ],
            ];

        
            foreach ($polygons as $polygon) {

                $coordinates = $polygon['coordinates'] ?? null;
                if ($coordinates) {

                    $multiPolygon['features'][0]['geometry']['coordinates'][] = [$coordinates[0]];
                }
            }

            return $multiPolygon;
        }

        foreach ($items as $index => $item) {

            $newSheet = clone $templateSheet;

            $batch = Batch::where('batch_code', $item['batch_id'])->first();

            if($batch && !empty($batch->drums) ){
                $rubbers = count($batch->drums) > 0 ?  $batch->drums[0]?->rolling?->rubbers()->orderBy('package_code', 'asc')->get() : collect();

                $newSheet->setCellValue('C2', $batch->batch_code);
                $newSheet->setCellValue('H3', $batch->bale_count * 35 / 1000);
                $newSheet->setCellValue('H4', $batch->date);


                $farm = count($batch->drums) > 0 ? optional($batch->drums[0]?->rolling->area->farm) : "";

                if ($farm) {

                    $web_maps = [
                        1 => "https://experience.arcgis.com/experience/c7fd133ed2e040c7a1a4da2d87ff97cc",
                        2 => "https://experience.arcgis.com/experience/eb50e5662a3f48cfa87f084d46cd4c58",
                        3 => "https://experience.arcgis.com/experience/d9f79e22f99f4c6b8cb6fec7517ca266",
                        4 => "https://experience.arcgis.com/experience/38db7edf94864a1492c462a77cdaf2cd",
                        5 => "https://experience.arcgis.com/experience/288fad0b651641a8a4700c4a10d5673b",
                        6 => "https://experience.arcgis.com/experience/cd1da90d93594777b4047f06f0378f91",
                        7 => "https://experience.arcgis.com/experience/5091e52aaf154025afa43ec994c465f2",
                        8 => "https://experience.arcgis.com/experience/3600c167fe8f429caf6b7d625f57abbf",
                    ];

                     $qrCode = new QrCode(
                        data: $web_maps[$farm->id],
                        encoding: new Encoding('UTF-8'),
                        errorCorrectionLevel: ErrorCorrectionLevel::Low,
                        margin: 10
                    );

                    $writer = new PngWriter();  
                    $result = $writer->write($qrCode);  
                    
                    $qrCodeFilePath = tempnam(sys_get_temp_dir(), 'qr_code_') . '.png';  
                    file_put_contents($qrCodeFilePath, $result->getString());


                    $drawing = new \PhpOffice\PhpSpreadsheet\Worksheet\Drawing();
                    $drawing->setPath($qrCodeFilePath);
                    $drawing->setCoordinates('J3'); 
                    $drawing->setOffsetX(15); 
                    $drawing->setOffsetY(15 ); 
                    $drawing->setHeight(100); 
                    $drawing->setWorksheet($newSheet);

                    $qr_codes[] = $qrCodeFilePath;

                    $newSheet->setCellValue('J2', $web_maps[$farm->id] ?? '');

                }

                $newSheet->setCellValue('H6', $farm->name ?? '');



                $row = 10;

                foreach ($rubbers as $index => $rubber) {
                    
                    $newSheet->setCellValue("A{$row}", $rubber->truck_name);
                    $newSheet->setCellValue("B{$row}", $rubber->date . " " . $rubber->time);
                    $newSheet->setCellValue("C{$row}", implode(', ', $rubber->plots->pluck('id_lo')->toArray()));
                    $newSheet->setCellValue("D{$row}", implode(', ', $rubber->plots->pluck('tenlo')->toArray()));
                    $newSheet->setCellValue("E{$row}", implode(', ', $rubber->plots->pluck('giong')->toArray()));
                    $newSheet->setCellValue("F{$row}", implode(', ', $rubber->plots->pluck('dientich')->toArray()));
                    
                    $newSheet->setCellValue("G{$row}", 'Yes');
                    $newSheet->setCellValue("H{$row}", 'Yes');
                    $newSheet->setCellValue("I{$row}", implode(', ', $rubber->plots->map(function ($plot) {
                        return "[{$plot->x}, {$plot->y}]";
                    })->toArray()));

                    $newSheet->setCellValue("J{$row}", json_encode(
                        convertPolygonsToMultiPolygon(
                            array_map(function ($geojson) {
                                return json_decode($geojson, true); 
                            }, $rubber->plots->pluck('geojson')->toArray()), 
                            []
                        ), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT)
                    );
                
                    $row++;;
                }

                $newSheet->setTitle($batch->batch_code);


                $qrCode = new QrCode(
                    data: $batch->batch_code,
                    encoding: new Encoding('UTF-8'),
                    errorCorrectionLevel: ErrorCorrectionLevel::Low,
                    margin: 10
                );

                $writer = new PngWriter();  
                $result = $writer->write($qrCode);  
                
                $qrCodeFilePath = tempnam(sys_get_temp_dir(), 'qr_code_') . '.png';  
                file_put_contents($qrCodeFilePath, $result->getString());


                $drawing = new \PhpOffice\PhpSpreadsheet\Worksheet\Drawing();
                $drawing->setPath($qrCodeFilePath);
                $drawing->setCoordinates('A2'); 
                $drawing->setOffsetX(15); 
                // $drawing->setOffsetY(10); 
                $drawing->setHeight(100); 
                $drawing->setWorksheet($newSheet);

                $spreadsheet->addSheet($newSheet);

                $qr_codes[] = $qrCodeFilePath;
            }
    
        }
        
        $spreadsheet->setActiveSheetIndex(1);

        return response()->streamDownload(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        }, 'dds.xlsx');
    }

    






}
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\Company;
use App\Models\Contract;
use App\Models\Shipment;
use App\Models\Batch;
use Illuminate\Support\Facades\Gate;
use App\Models\Warehouse;

class ShipmentTNSRController extends Controller
{
    public function index()
    {
        $companyName = 'TNSR'; 
        
        $company = Company::where('code', $companyName)->first();

        
        if ($company) {
            $batches = $company->batches; 
        } else {
            $batches = collect(); 
        }

        $shipments = Shipment::where('tnsr', 1)->get();

        // $shipments = Shipment::all();

        // dd($contracts);

        if (Gate::allows('khoCRCK2') || Gate::allows('admin') ) {
            return view('admin.shipments.TNSR.index' , compact('batches', 'shipments', 'companyName'));
        } else {
            abort(403, 'Bạn không có quyền truy cập.');
        }

        
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd(explode(',', $request->input('batches')));
        $batchIds = explode(',', $request->input('batches')); 

        
        Batch::whereIn('id', $batchIds)->update(['exported' => 1,'shipment_id' => $request->shipment_id]);

        
        $batches = Batch::whereIn('id', $batchIds)->with('warehouse')->get();
        
        foreach ($batches as $batch) {
            if ($batch->warehouse) {
                $batch->warehouse->batch_id = null; 
                $batch->shipment->status = 1;
                $batch->shipment->save();
                $batch->warehouse->save();
            }
        }



        return redirect()->route('shipmentsTNSR.index')->with('success', 'Xuất hàng thành công');
    }


    public function shipTnsr(Request $request)
    {
        
        $shipment = new Shipment();
        $shipment->ma_xuat = $request->input('ma_xuat');
        $shipment->loai_hang = $request->input('loai_hang');
        $shipment->so_luong = $request->input('so_luong');
        $shipment->ngay_xuat = $request->input('ngay_xuat');
        $shipment->ngay_nhan_hang = $request->input('ngay_nhan_hang');
        $shipment->ngay_dong_cont = $request->input('ngay_xuat');
        $shipment->tnsr = 1;

        if ($request->hasFile('pdf') && $request->file('pdf')->isValid()) {
            $file = $request->file('pdf');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('contract_orders'), $fileName);
            $shipment->pdf = $fileName;
        }

        $shipment->save();

        return redirect()->back()->with('success', 'Lệnh xuất hàng đã được thêm!');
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
        $order = Shipment::findOrFail($id); 

        $companyName = 'TNSR'; 
        
        $company = Company::where('code', $companyName)->first();

        if ($company) {
            $batches = $company->batches; 
        } else {
            $batches = collect(); 
        }

        $wares = Warehouse::whereIn('name', ['TNSR'])
        ->orderBy('id', 'asc')
        ->get()
        ->groupBy('name');

        if (Gate::allows('khoTNSR') || Gate::allows('admin') ) {
            return view('admin.shipments.TNSR.edit' , compact('order', 'batches', 'wares'));
        } else {
            abort(403, 'Bạn không có quyền truy cập.');
        }
        
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function updateShipment(Request $request)
    {
        $item = Shipment::find($request->id); 
        if ($item) {
            $item->customer_status = $request->status;
            $item->note = $request->note;
            $item->save();
            return response()->json(['message' => 'Cập nhật thành công!']);
        }
        return response()->json(['message' => 'Không tìm thấy đơn hàng!'], 404);
    }
}
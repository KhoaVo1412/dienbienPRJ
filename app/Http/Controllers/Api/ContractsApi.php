<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Middleware\CheckUserLoggedIn;
use Illuminate\Support\Facades\Auth;
use App\Models\Contract;
use App\Models\Customer;
use App\Models\Shipment;
use App\Models\Batch;


class ContractsApi extends Controller
{
    public function __construct()
    {
        $this->middleware(CheckUserLoggedIn::class)->except(['login']);
    }
    public function getContracts()
    {

        if (Auth::user()->block == 1) {
            return response()->json([
                'status' => 'error',
                'message' => 'Bạn không có quyền xem mục này',
            ], 403);
        }

        $user = Auth::user();
        $customer = $user->customer;

        if ($customer || $user->roless->pluck('name')->contains('Admin')) {

            if ($customer) {
                $customer_info = [
                    "id" => $customer->id,
                    "name" => $customer->name,
                    "email" => $customer->email,
                    "phone" => $customer->phone,
                    "description" => $customer->description,
                    "company" => $customer->company,
                ];

                $contracts = $customer->contracts->map(function ($contract) {
                    return [
                        'id' => $contract->id,
                        'mahd' => $contract->contract_number,
                        'ngayhd' => $contract->contract_date,
                        'so_ngay_hd' => null,
                        'loai_hd' => $contract->contract_type->name,
                    ];
                });
            } else {
                $customer_info = null;

                $contracts = Contract::all()->map(function ($contract) {
                    return [
                        'id' => $contract->id,
                        'mahd' => $contract->contract_number,
                        'ngayhd' => $contract->contract_date,
                        'so_ngay_hd' => null,
                        'loai_hd' => $contract->contract_type->name,
                    ];
                });
            }

            $result = [
                'customer_info' => $customer_info,
                'contracts' => $contracts,
            ];

            return response()->json([
                'status' => 1,
                'contracts_info' => $result
            ]);
        }

        return response()->json([
            'status' => 0,
            'message' => "Không có hợp đồng"
        ]);
    }

    public function getDetailContract(Request $request)
    {

        $user = Auth::user();

        // if(Auth::user()->block == 1){
        //     return response()->json([
        //         'status' => 'error',
        //         'message' => 'Bạn không có quyền xem mục này',
        //     ], 403);
        // }

        // dd($user);

        $customer = $user->customer;

        // dd($customer);


        // dd($request->all());

        if ($customer || $user->roless->pluck('name')->contains('Admin')) {

            $contract_number = trim($request->contract_number, '"');

            $contract_detail =  Contract::where('contract_number', $contract_number)->with('contract_type')->first();

            if ($customer) {
                $customer_info = [
                    "id" => $customer->id,
                    "name" => $customer->name,
                    "email" => $customer->email,
                    "phone" => $customer->phone,
                    "description" => $customer->description,
                    "company" => $customer->company,
                ];
            } else {
                $cus = Customer::find($contract_detail->customer_id);

                if ($cus) {
                    $customer_info = [
                        "id" => $cus->id,
                        "name" => $cus->name,
                        "email" => $cus->email,
                        "phone" => $cus->phone,
                        "description" => $cus->description,
                        "company" => $cus->company,
                    ];
                } else {
                    $customer_info = null;
                }
            }


            if (true) {

                $contract_detail->file_scan_pdf = asset($contract_detail->file_scan_pdf);

                $contract_detail->count_contract = $contract_detail->count_contract . " tấn";


                $shipments = Shipment::where('so_hop_dong', $contract_detail->contract_number)->get();

                $shipments = $shipments->map(function ($shipment) {
                    $shipment->pdf = $shipment->pdf ? asset('contract_orders/' . $shipment->pdf) : null;

                    $lots_codes = $shipment->lo_hang ? json_decode($shipment->lo_hang, true) : [];

                    $lots_info = [];
                    foreach ($lots_codes as $code) {
                        $lot = Batch::where('batch_code', $code)->first();
                        if ($lot) {
                            $lots_info[] = [
                                'code' => $lot->batch_code,
                                'supplier_code' => $lot->company->code,
                            ];
                        }
                    }

                    $shipment->plots = $lots_info;


                    unset($shipment->lo_hang);
                    // unset($shipment->ngay_dong_cont);

                    return $shipment;
                });


                $contract_detail->shipments = $shipments;



                $result = [
                    'customer_info' => $customer_info,
                    'contract_detail' => $contract_detail,
                ];

                return response()->json([
                    'status' => 1,
                    'contracts_info' => $result,
                ]);
            }
        }

        return response()->json([
            'status' => 0,
            'message' => "Không có quyền truy cập"
        ]);
    }
}

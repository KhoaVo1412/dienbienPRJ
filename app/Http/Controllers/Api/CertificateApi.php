<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Certificate;
use Illuminate\Support\Facades\Auth;

use App\Http\Middleware\CheckUserLoggedIn;



class CertificateApi extends Controller
{
    public function __construct()
    {
        $this->middleware(CheckUserLoggedIn::class)->except(['login']);
    }
    public function CertificateApi()
    {

        // dd(Auth::user());
        
            if (Auth::user()->block == 1) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Bạn không có quyền xem mục này.',
                ], 403);
            }
        
        

        $certificates = Certificate::select('id', 'name', 'file_path')->get()->map(function ($certificate) {
            $certificate->file_path = url('certificates_file/' . $certificate->file_path); // Thêm URL đầy đủ
            return $certificate;
        });

        return response()->json([
            'status' => 'success',
            'results' => $certificates,
        ]);
    }
}
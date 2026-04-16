<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;

class VerifyApiTokenMobile
{
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->header('Authorization');
        if (!$token) {
            return response()->json(['error' => 'Bạn chưa đăng nhập, vui lòng đăng nhập.'], 401);
        }
        try {
            $jwtToken = str_ireplace('Bearer ', '', $token);
            $user = JWTAuth::setToken($jwtToken)->authenticate();
        } catch (\Exception $e) {
            return response()->json(['error' => 'Token có thể đã hết hạn, không hợp lệ hoặc đã thay đổi.'], 401);
        }
        return $next($request);
    }
}

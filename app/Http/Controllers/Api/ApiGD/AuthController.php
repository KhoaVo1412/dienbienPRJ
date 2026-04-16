<?php

namespace App\Http\Controllers\Api\ApiGD;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Mail\ForgotPasswordMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;

class AuthController extends Controller
{
    /**
     * Unified Register for Factory and Garden
     */
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|confirmed|min:6',
            'roles'    => 'required|array', // Accept legacy role IDs
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 400);
        }

        try {
            $user = User::create([
                'name'     => $request->name,
                'email'    => $request->email,
                'password' => Hash::make($request->password),
            ]);

            // Attach to legacy roless
            $user->roless()->attach($request->roles);

            // Set customer type if role 17 is present
            if (in_array(17, $request->roles)) {
                $user->type = 1;
                $user->save();
            }

            // Sync to Spatie
            $user->syncSpatieRoles();

            return response()->json([
                'message' => 'Đăng ký thành công.',
                'user'    => $user
            ], 201);

        } catch (\Exception $e) {
            return response()->json(['error' => 'Lỗi khi đăng ký: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Unified Login for Factory and Garden
     */
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 400);
        }

        try {
            $credentials = $request->only('email', 'password');

            // 1. Attempt login with JWT
            if (!$token = JWTAuth::attempt($credentials)) {
                return response()->json(['error' => 'Đăng nhập thất bại, kiểm tra lại thông tin!!!'], 401);
            }

            $user = Auth::user();

            // Check if user is blocked (from Factory logic)
            if ($user->block === 1) {
                return response()->json(['error' => 'Tài khoản của bạn đã bị khóa.'], 403);
            }

            // 2. Fetch Roles and Permissions (Spatie)
            $userPermissions = $user->getAllPermissions()->pluck('name')->mapWithKeys(fn($p) => [$p => "1"]);
            $userRoles = $user->getRoleNames()->mapWithKeys(fn($role) => [$role => "1"]);

            return response()->json([
                'token'   => $token,
                'user'    => $user,
                'roles'   => $userRoles,
                'permissions' => $userPermissions,
                'message' => 'Đăng nhập thành công.'
            ], 200)->header('Authorization', 'Bearer ' . $token);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Lỗi khi xử lý đăng nhập: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Logout
     */
    public function logout(Request $request)
    {
        try {
            JWTAuth::invalidate(JWTAuth::getToken());
            return response()->json(['message' => 'Đăng xuất thành công.'], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Lỗi khi đăng xuất.'], 500);
        }
    }

    /**
     * Change Password
     */
    public function changePassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'current_password' => 'required',
            'new_password'     => 'required|min:6|confirmed',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 400);
        }

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return response()->json(['error' => 'Mật khẩu hiện tại không chính xác.'], 401);
        }

        $user->password = Hash::make($request->new_password);
        $user->save();

        return response()->json(['message' => 'Đổi mật khẩu thành công.'], 200);
    }

    /**
     * Forgot Password
     */
    public function forgotPassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email'
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 400);
        }

        $user = User::where('email', $request->email)->first();
        if (!$user) {
            return response()->json(['error' => 'Email không tồn tại.'], 404);
        }

        $token = Str::random(60);
        $user->reset_password_token = $token;
        $user->save();

        $resetLink = url('/password/reset/' . $token);
        
        try {
            Mail::to($user->email)->send(new ForgotPasswordMail($resetLink, $user->name));
            return response()->json(['message' => 'Liên kết đặt lại mật khẩu đã được gửi.'], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Lỗi gửi mail: ' . $e->getMessage()], 500);
        }
    }
}

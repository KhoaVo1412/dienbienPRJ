<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Mail\ForgotPasswordMail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class LoginApi extends Controller
{
    public function loginApi(Request $request)
    {
        try {
            $credentials = $request->only('email', 'password');

            if (Auth::attempt($credentials) && Auth::user()->block !== 1) {
                $user = Auth::user();

                if (!$user) {
                    throw new \Exception('User instance is null');
                }

                if (empty($user->remember_token)) {
                    $newToken = Str::random(60);
                    $user->remember_token = $newToken;

                    if (!($user instanceof User)) {
                        throw new \Exception('The $user is not an instance of User');
                    }

                    $user->save();
                }

                return response()->json([
                    'remember_token' => $user->remember_token,
                    'message' => 'Đăng nhập thành công',
                    'user' => $user
                ], 200);
            }

            return response()->json(['error' => 'Đăng nhập thất bại, kiểm tra lại thông tin!!!'], 401);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Lỗi khi xử lý đăng nhập: ' . $e->getMessage()], 500);
        }
    }
    public function logoutApi(Request $request)
    {
        try {
            $user = Auth::user();

            if ($user) {
                // Không xóa token, chỉ trả về phản hồi rằng người dùng đã logout
                return response()->json([
                    'message' => 'Đăng xuất thành công, token vẫn hợp lệ.'
                ], 200);
            }

            return response()->json(['error' => 'Người dùng không tồn tại hoặc chưa đăng nhập.'], 401);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Lỗi khi xử lý đăng xuất: ' . $e->getMessage()], 500);
        }
    }
    public function register(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email',
                'password' => 'required|confirmed',
                'roless' => 'required|array',
                'roless.*' => 'exists:roless,id',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'errors' => $validator->errors(),
                    'message' => 'Đăng ký không thành công, dữ liệu không hợp lệ.'
                ], 422);
            }

            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password), // Mã hóa mật khẩu
            ]);
            $user->roless()->attach($request->roless);

            if (in_array(17, $request->roless)) {  // 17 là role 'customer' trong bảng roless
                $user->type = 1;  // Gán thuộc tính 'type' là 1 cho khách hàng
                $user->save();
            }

            return response()->json([
                'message' => 'Đăng ký thành công!',
                'user' => $user,
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Lỗi khi đăng ký: ' . $e->getMessage(),
            ], 500);
        }
    }
    public function changePasswordApi(Request $request)
    {
        try {
            $validated = $request->validate([
                'email' => 'required|email',
                'current_password' => 'required',
                'new_password' => 'required|confirmed',  // Xác nhận mật khẩu mới
            ]);

            $credentials = [
                'email' => $request->email,
                'password' => $request->current_password,  // Key 'password' để dùng với Auth::attempt()
            ];

            if (!Auth::attempt($credentials)) {
                return response()->json(['error' => 'Mật khẩu hiện tại không chính xác'], 401);
            }

            $user = User::where('email', $request->email)->first();
            if (!$user) {
                return response()->json(['error' => 'Không tìm thấy người dùng'], 404);
            }

            if (Hash::check($request->new_password, $user->password)) {
                return response()->json(['error' => 'Mật khẩu mới không được giống với mật khẩu cũ'], 400);
            }

            $user->password = Hash::make($request->new_password);
            $user->save();

            return response()->json(['message' => 'Đổi mật khẩu thành công'], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Lỗi khi xử lý đổi mật khẩu: ' . $e->getMessage(),
            ], 500);
        }
    }
    public function forgotPasswordApi(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $user = User::where('email', $request->email)->first();
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Email không tồn tại trong hệ thống.'
            ], 404);
        }

        $token = Str::random(60);

        $user->reset_password_token = $token;
        $user->save();

        $resetLink = url('/password/reset/' . $token);

        try {
            Mail::to($user->email)->send(new ForgotPasswordMail($resetLink));
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Không thể gửi email. Vui lòng thử lại sau.'
            ], 500);
        }

        return response()->json([
            'success' => true,
            'message' => 'Liên kết đặt lại mật khẩu đã được gửi tới email của bạn.',
            'reset_link' => $resetLink // Optional: Include reset link for testing
        ], 200);
    }
}

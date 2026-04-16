<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Roless;
use Illuminate\Support\Facades\Gate;

use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $roless = Roless::all();
        $users = User::all();

        if (Gate::allows('admin')) {
            return view('users.create', compact('roless', 'users'));
        } else {
            abort(403, 'Bạn không có quyền truy cập.');
        }
    }

    public function toggleLock(Request $request)
    {
        $user = User::find($request->user_id);

        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Người dùng không tồn tại']);
        }

        $user->block = !$user->block;
        $user->save();

        $message = $user->block
            ? 'Tài khoản đã bị khóa.'
            : 'Tài khoản đã được mở khóa.';

        return response()->json(['success' => true, 'message' => $message]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create() {}

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        // dd($request->all());
        // dd(in_array(17, $request->roless));
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required',
            'roless' => 'required|array',
            'roless.*' => 'exists:roless,id',
        ]);


        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
        ]);

        if (in_array(17, $request->roless)) {  //17 is role customer in roless table
            $user->type = 1;
            $user->save();
        }

        $user->roless()->attach($request->roless);
        $user->syncSpatieRoles();

        return redirect()->back()->with('success', 'Thêm người dùng thành công!');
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
        $user = User::findOrFail($id);
        $users = User::all();

        $roless = Roless::all();

        if (Gate::allows('admin')) {
            return view('users.edit', compact('roless', 'users', 'user'));
        } else {
            abort(403, 'Bạn không có quyền truy cập.');
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $id,
            'password' => 'nullable',
            'roless' => 'required|array',
            'roless.*' => 'exists:roless,id',
        ]);


        $user = User::findOrFail($id);


        $user->name = $request->name;
        $user->email = $request->email;

        if ($request->filled('password')) {
            $user->password = bcrypt($request->password);
        }

        $user->save();

        $user->roless()->sync($request->roless);
        $user->syncSpatieRoles();

        return redirect()->back()->with('success', 'Cập nhật người dùng thành công!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = User::findOrFail($id);

        $user->delete();

        return redirect()->route('users.index')->with('success', 'Xóa thành công');
    }


    public function change_pass_view()
    {

        return view("auth.passwords.reset");
    }


    public function change_pass(Request $request)
    {

        // dd($request->all());

        $validator = Validator::make($request->all(), [
            'name' => ['required'],
            'password' => ['required', 'confirmed'],
            'password_confirmation' => ['required', 'same:password'],
        ], [

            'password.confirmed' => 'Mật khẩu và xác nhận mật khẩu không khớp.',
            'password_confirmation.same' => 'Mật khẩu và xác nhận mật khẩu không khớp.',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $user = User::findOrFail($request->user_id);

        // dd($user);

        $user->name = $request->input('name');

        if ($request->has('password') && $request->password !== '') {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->back()->with('status', 'Thông tin của bạn đã được cập nhật thành công.');
    }
}

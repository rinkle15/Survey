<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\LoginRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function index()
    {
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.auth.login');
    }

    public function login(LoginRequest $request)
    {
        $data = Auth::guard('admin')->attempt(
            $request->only(
                'email',
                'password'
            )
        );
        if ($data == 0) {
            return response()->json([
                'message' => 'invalid credentials.',
            ], 400);
        }
        return response()->json([
            'message' => 'login successfully.',
        ]);
    }

    public function loginWeb(Request $request)
    {
        if (!isset($request->authCode)) {
            return response()->json([
                'message' => 'invalid credentials.',
            ], 400);
        }

        $user = User::whereauthcode($request->authCode)->first();
        if (!isset($user)) {
            return response()->json([
                'message' => 'Auth code is expired.',
            ], 400);
        }
        $user->authCode = null;
        $user->save();
        $user->refresh();
        Auth::guard('admin')->login($user);
        return redirect()->route('admin.dashboard');
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('admin.login');
    }
}

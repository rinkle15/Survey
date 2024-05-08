<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\LoginRequest;
use App\Http\Resources\UserResource;
use App\Models\LoginLog;
use App\Models\User;
use App\Traits\GeneratesApiToken;
use App\Traits\SendResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    use GeneratesApiToken, SendResponse;

    public function login(LoginRequest $request)
    {
        $user = User::where("uq_number", $request->uq_number)->first();
        if (!$user) {
            return $this->sendResponse("Invalid credentials", "", 400);
        }

        if (!Hash::check($request->password, $user->password)) {
            return $this->sendResponse("Please enter valid password.", [], 400);
        }

        if (!$user->is_active) {
            return $this->sendResponse("Your account deactivated. Please contact to support.", [], 400);
        }

        LoginLog::create([
            "user_id" => $user->id,
            "location" => $request->location,
            "latitude" => $request->latitude,
            "longitude" => $request->longitude,
        ]);

        $tokens = $this->requestAccessToken($user->uq_number, $request->password);
        return (new UserResource($user))->additional([
            'success' => true,
            'message' => "Login successfully.",
            "data" => ["auth" => $tokens]
        ]);
    }

    public function logout(Request $request)
    {
        $token = Auth::user()->currentAccessToken();
        $token->revoke();
        return $this->sendResponse('Logged out successfully.', (object) [], 200);
    }
}

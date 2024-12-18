<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\VehicleTypeClickResource;
use App\Http\Resources\VehicleTypeResource;
use App\Models\VehicleType;
use App\Models\VehicleTypeClickLogs;
use App\Traits\SendResponse;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class CommonController extends Controller
{
    use  SendResponse;

    public function dashboard()
    {
        $vehicle_types = VehicleType::withCount(['vehicle_type_click_logs' => function ($query) {
            $query->whereUserId(Auth::id());
        }])
            ->get();
        $vehicle_types = VehicleTypeResource::collection($vehicle_types);

        $latest_logs = VehicleTypeClickLogs::with('vehicle_type')->whereUserId(Auth::id())->latest()->limit(10)->get();
        $latest_logs = VehicleTypeClickResource::collection($latest_logs);

        return $this->sendResponse(
            'Details load successfully.',
            [
                "vehicle_types" => $vehicle_types,
                "latest_logs" => $latest_logs
            ],
            200
        );
    }

    public function updateCount(Request $request)
    {
        Log::alert(Carbon::now());
        $vehicleType = VehicleType::find($request->vehicle_type_id);
        if (!$vehicleType) {
            return $this->sendResponse('Vehicle type not found.', (object)[], 404);
        }

        VehicleTypeClickLogs::create([
            "user_id" => Auth::id(),
            "vehicle_type_id" => $request->vehicle_type_id
        ]);

        return $this->sendResponse('Count save successfully.', (object)[], 200);
    }
}

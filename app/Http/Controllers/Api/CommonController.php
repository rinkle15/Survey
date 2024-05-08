<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\VehicleTypeClickResource;
use App\Http\Resources\VehicleTypeResource;
use App\Models\VehicleType;
use App\Models\VehicleTypeClickLogs;
use App\Traits\SendResponse;
use Illuminate\Support\Facades\Auth;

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
}

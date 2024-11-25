<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreVehicleTypeRequest;
use App\Models\VehicleType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;

class VehicleTypeController extends Controller
{
    public function index()
    {
        $page = "vehicle_types";
        return view('admin.vehicle_types.index', compact('page'));
    }

    public function show(Request $request)
    {
        $column = $request->columns[$request->order[0]['column']]["name"];
        $dir = $request->order[0]['dir'];

        $query = new VehicleType();

        return DataTables::of($query->orderBy($column, $dir))
            ->addIndexColumn()
            ->editColumn('action', function (VehicleType $vehicleType) {
                return '<div class="">
                            <a href="' . route('admin.vehicle-types.edit', $vehicleType->id) . '" class="btn btn-sm btn-primary" >
                                <i class="fa fa-edit"></i>
                            </a>
                            <span class="btn btn-sm btn-danger" onclick="deleteData(' . $vehicleType->id . ')">
                                <i class="fa fa-trash"></i>
                            </span>
                        </div>';
            })
            ->editColumn('created_at', function (VehicleType $vehicleType) {
                return $vehicleType->created_at->format("d M, Y");
            })
            ->editColumn('icon', function (VehicleType $vehicleType) {
                if ($vehicleType->icon_url) {
                    return "<img src='$vehicleType->icon_url' width='150' height='150'>";
                }
                return "-";
            })
            ->rawColumns(['action', 'icon'])
            ->make(true);
    }

    public function create()
    {
        $page = "vehicle_types";
        return view('admin.vehicle_types.create', compact('page'));
    }

    public function store(StoreVehicleTypeRequest $request)
    {
        $data = $request->all();
        if ($request->icon) {
            $data['icon'] = $request->icon->store('vehicle_types', 'public');
        }
        VehicleType::create($data);
        return response()->json(['message' => 'Data save successfully.'], 200);
    }

    public function edit($id)
    {
        $page = "vehicle_types";
        $data = VehicleType::find($id);
        return view('admin.vehicle_types.edit', compact('page', 'data'));
    }

    public function update(StoreVehicleTypeRequest $request, $id)
    {
        $vehicleType = VehicleType::find($id);
        $data = $request->only('name');

        if ($request->icon) {
            if ($vehicleType->icon) {
                Storage::delete("public/" . $vehicleType->icon);
            }
            $data['icon'] = $request->icon->store('vehicle_types', 'public');
        }

        VehicleType::whereId($id)->update($data);
        return response()->json(['message' => 'Data updated successfully.'], 200);
    }

    public function destroy($id)
    {
        $data = VehicleType::find($id);
        if ($data && $data->icon) {
            Storage::delete("public/" . $data->icon);
        }

        VehicleType::whereId($id)->delete();
        return response()->json(['message' => 'Data delete successfully.'], 200);
    }
}

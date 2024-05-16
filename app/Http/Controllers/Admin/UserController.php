<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreUserRequest;
use App\Models\LoginLog;
use App\Models\User;
use App\Models\VehicleTypeClickLogs;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Str;

class UserController extends Controller
{
    public function index()
    {
        $page = "users";
        return view('admin.users.index', compact('page'));
    }

    public function show()
    {
        return DataTables::of(User::whereRole('user')->get())
            ->addIndexColumn()
            ->editColumn('action', function (User $user) {
                return '<div class="">
                            <a href="' . route('admin.users.edit', $user->id) . '" class="btn btn-sm btn-primary" >
                                <i class="fa fa-edit"></i>
                            </a>
                            <span class="btn btn-sm btn-danger" onclick="deleteData(' . $user->id . ')">
                                <i class="fa fa-trash"></i>
                            </span>
                            <br>
                            <a href="' . route('admin.users.loginLogPage', $user->id) . '" class="btn btn-sm btn-primary mt-1" >
                                Login Logs
                            </a>
                            <br>
                            <a href="' . route('admin.users.clickLogPage', $user->id) . '" class="btn btn-sm btn-primary mt-1" >
                                Click Logs
                            </a>
                        </div>';
            })
            ->editColumn('status', function (User $user) {
                if ($user->is_active) {
                    return 'Active';
                } else {
                    return 'Deactive';
                }
            })
            ->editColumn('created_at', function (User $user) {
                return $user->created_at->format("d M, Y");
            })
            ->rawColumns(['action', 'status'])
            ->make(true);
    }

    public function create()
    {
        $page = "users";
        $password = Str::random(6);
        return view('admin.users.create', compact('page', 'password'));
    }

    public function store(StoreUserRequest $request)
    {
        $data = $request->all();
        $data['password'] = Hash::make($request->password);
        $user = User::create($data);
        $uq_number = Str::random(8);
        $replacementLength = strlen((string)$user->id);
        $keepSubstring = Str::substr($uq_number, 0, -$replacementLength);
        $user->uq_number =  $keepSubstring . (string)$user->id;
        $user->save();
        return response()->json(['message' => 'User save successfully.'], 200);
    }

    public function edit($id)
    {
        $page = "users";
        $data = User::find($id);
        return view('admin.users.edit', compact('page', 'data'));
    }

    public function update(StoreUserRequest $request, $id)
    {
        $data = $request->only('name', 'email', 'mobile', 'location');
        if (isset($request->password)) {
            $data['password'] = Hash::make($request->password);
        }
        $data['is_active'] = $request->is_active ? true : false;
        User::whereId($id)->update($data);
        return response()->json(['message' => 'User updated successfully.'], 200);
    }

    public function destroy($id)
    {
        User::whereId($id)->delete();
        return response()->json(['message' => 'User delete successfully.'], 200);
    }

    public function loginLogPage($user_id)
    {
        $page = "users";
        $user = User::find($user_id);
        return view('admin.users.login_logs', compact('page', 'user'));
    }

    public function loginLogList(Request $request, $user_id)
    {
        return DataTables::of(LoginLog::whereUserId($user_id)->get())
            ->addIndexColumn()
            ->editColumn('action', function (LoginLog $loginLog) {
                return '<div class="">
                            <span class="btn btn-sm btn-danger" onclick="deleteData(' . $loginLog->id . ')">
                                <i class="fa fa-trash"></i>
                            </span>
                            <br>
                        </div>';
            })
            ->editColumn('created_at', function (LoginLog $loginLog) {
                return $loginLog->created_at->format("d M, Y H:m:s");
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function loginLogDelete($id)
    {
        LoginLog::whereId($id)->delete();
        return response()->json(['message' => 'Log deleted successfully.'], 200);
    }

    public function clickLogPage($user_id)
    {
        $page = "users";
        $user = User::find($user_id);
        return view('admin.users.click_logs', compact('page', 'user'));
    }

    public function clickLogList(Request $request, $user_id)
    {
        return DataTables::of(VehicleTypeClickLogs::with(['vehicle_type'])->whereUserId($user_id)->get())
            ->addIndexColumn()
            ->editColumn('action', function (VehicleTypeClickLogs $vehicleTypeClickLogs) {
                return '<div class="">
                            <span class="btn btn-sm btn-danger" onclick="deleteData(' . $vehicleTypeClickLogs->id . ')">
                                <i class="fa fa-trash"></i>
                            </span>
                            <br>
                        </div>';
            })
            ->editColumn('created_at', function (VehicleTypeClickLogs $vehicleTypeClickLogs) {
                return $vehicleTypeClickLogs->created_at->format("d M, Y H:m:s");
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function clickLogDelete($id)
    {
        VehicleTypeClickLogs::whereId($id)->delete();
        return response()->json(['message' => 'Log deleted successfully.'], 200);
    }
}

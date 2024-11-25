<?php

namespace App\Http\Controllers\Admin;

use App\Exports\LoginLogExport;
use App\Exports\VehicleTypeClickLogExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreUserRequest;
use App\Models\LoginLog;
use App\Models\User;
use App\Models\VehicleTypeClickLogs;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

class UserController extends Controller
{
    public function index()
    {
        $page = "users";
        return view('admin.users.index', compact('page'));
    }

    public function show(Request $request)
    {

        $column = $request->columns[$request->order[0]['column']]["name"];
        $dir = $request->order[0]['dir'];

        $query = User::whereRole('user');

        return DataTables::of($query->orderBy($column, $dir))
            ->addIndexColumn()
            ->editColumn('action', function (User $user) {
                return '<div class="">
                            <div class="dropdown">
                                <button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    &#8230;
                                </button>
                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                    <a class="dropdown-item" href="' . route('admin.users.edit', $user->id) . '">Edit</a>
                                    <a class="dropdown-item disabled-link" href="#" onclick="deleteData(' . $user->id . ')">Delete</a>
                                    <a class="dropdown-item" href="' . route('admin.users.loginLogPage', $user->id) . '">Login Logs</a>
                                    <a class="dropdown-item" href="' . route('admin.users.clickLogPage', $user->id) . '">Click Logs</a>
                                </div>
                            </div>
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
                return $user->created_at->setTimezone('Asia/Kolkata')->format("d M, Y");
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
        $column = $request->columns[$request->order[0]['column']]["name"];
        $dir = $request->order[0]['dir'];

        $query = LoginLog::whereUserId($user_id);

        return DataTables::of($query->orderBy($column, $dir))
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
                return $loginLog->created_at->setTimezone('Asia/Kolkata')->format("d M, Y H:i:s");
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function loginLogDelete($id)
    {
        LoginLog::whereId($id)->delete();
        return response()->json(['message' => 'Log deleted successfully.'], 200);
    }

    public function loginLogCSV($user_id)
    {
        $user = User::find($user_id);
        $filters = ['user_id' => $user_id,];
        return Excel::download(new LoginLogExport($filters), "$user->uq_number-login-logs.csv");
    }

    public function clickLogPage($user_id)
    {
        $page = "users";
        $user = User::find($user_id);
        return view('admin.users.click_logs', compact('page', 'user'));
    }

    public function clickLogList(Request $request, $user_id)
    {
        $column = $request->columns[$request->order[0]['column']]["name"];
        $dir = $request->order[0]['dir'];

        $query = VehicleTypeClickLogs::with(['vehicle_type'])->whereUserId($user_id);

        return DataTables::of($query->orderBy($column, $dir))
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
                return $vehicleTypeClickLogs->created_at->setTimezone('Asia/Kolkata')->format("d M, Y H:i:s");
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function clickLogDelete($id)
    {
        VehicleTypeClickLogs::whereId($id)->delete();
        return response()->json(['message' => 'Log deleted successfully.'], 200);
    }

    public function clickLogCSV($user_id)
    {
        $user = User::find($user_id);
        $filters = ['user_id' => $user_id,];
        return Excel::download(new VehicleTypeClickLogExport($filters), "$user->uq_number-click-logs.csv");
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\EmployeeRole;
use App\Repositories\Contracts\EmployeeRepositoryInterface;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;

use function Psy\debug;

class EmployeeController extends Controller
{
    protected EmployeeRepositoryInterface $employees;

    public function __construct(EmployeeRepositoryInterface $employees)
    {
        $this->employees = $employees;
    }

    // ================= LIST =================
    public function index()
    {
        return response()->json($this->employees->all(), 200);
    }

    // ================= CREATE =================
    public function store(Request $request)
    {

        // ✅ validation
        $request->validate([
            'title' => 'required',
            'email' => 'required|email|unique:employees,email',
            'password' => 'required|min:6',
            'roles' => 'array'
        ]);

        // ✅ generate employee_id
         $today = Carbon::now()->format('Ymd');
        $count = Employee::whereDate('created_at', Carbon::today())->count() + 1;
        $employeeId = 'EMP-' . $today . '-' . str_pad($count, 3, '0', STR_PAD_LEFT);

        $data = $request->all();
        $data['employee_id'] = $employeeId;

        // ✅ HASH PASSWORD
        $data['password'] = Hash::make($request->password);

        $employee = $this->employees->create($data);

         if ($request->has('roles')) {
            foreach ($request->roles as $roleId) {
                EmployeeRole::create([
                    'employee_id' => $employee->id,
                    'role_id' => $roleId
                ]);
            }
        }

        return response()->json($employee, 201);
    }


public function show(Employee $employee)
{
    // 👉 Repository ကနေ relation ပါပြီးသား data ယူ
    $employee = $this->employees->find($employee->id);

    return response()->json($employee, 200);
}

public function update(Request $request, Employee $employee)
{
    //dd($request->all()); // ✅ DEBUG LOG
    $employee = $this->employees->update($employee, $request->all());

    // ✅ DELETE OLD ROLES
    EmployeeRole::where('employee_id', $employee->id)->delete();

    // ✅ INSERT NEW
    if ($request->has('roles')) {
        foreach ($request->roles as $roleId) {
            EmployeeRole::create([
                'employee_id' => $employee->id,
                'role_id' => $roleId,
            ]);
        }
    }

    return response()->json($employee, 200);
}

    // ================= DELETE =================
    public function destroy(Employee $employee)
    {
        $this->employees->delete($employee);
        return response()->json(null, 204);
    }
}

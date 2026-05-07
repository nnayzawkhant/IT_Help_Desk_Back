<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\EmployeeRole;
use App\Repositories\Contracts\EmployeeRoleRepositoryInterface;
use Illuminate\Http\Request;

class EmployeeRoleController extends Controller
{
    protected EmployeeRoleRepositoryInterface $employeeRoles;

    public function __construct(EmployeeRoleRepositoryInterface $employeeRoles)
    {
        $this->employeeRoles = $employeeRoles;
    }

    // ================= LIST =================
    public function index()
    {
        return response()->json($this->employeeRoles->all(), 200);
    }

    // ================= CREATE =================
    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'role_id' => 'required|exists:roles,id',
        ]);

        $data = $request->only(['employee_id', 'role_id']);

        $employeeRole = $this->employeeRoles->create($data);

        return response()->json($employeeRole, 201);
    }

    // ================= SHOW =================
    public function show(EmployeeRole $employeeRole)
    {
        return response()->json($employeeRole, 200);
    }

    // ================= UPDATE =================
    public function update(Request $request, EmployeeRole $employeeRole)
    {
        $request->validate([
            'employee_id' => 'sometimes|required|exists:employees,id',
            'role_id' => 'sometimes|required|exists:roles,id',
        ]);

        $updated = $this->employeeRoles->update($employeeRole, $request->all());

        return response()->json($updated, 200);
    }

    // ================= DELETE =================
    public function destroy(EmployeeRole $employeeRole)
    {
        $this->employeeRoles->delete($employeeRole);

        return response()->json(null, 204);
    }
}

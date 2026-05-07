<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Repositories\Contracts\DepartmentRepositoryInterface;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DepartmentController extends Controller
{
    protected DepartmentRepositoryInterface $departments;

    public function __construct(DepartmentRepositoryInterface $departments)
    {
        $this->departments = $departments;
    }

    // ================= LIST =================
    public function index()
    {
        return response()->json($this->departments->all(), 200);
    }

    // ================= CREATE =================
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'is_active' => 'boolean'
        ]);

        // =========================
        // 🔥 AUTO GENERATE CODE (SAFE)
        // =========================
        do {
            $today = Carbon::now()->format('Ymd');

            $count = Department::whereDate('created_at', Carbon::today())->count() + 1;

            $departmentCode = 'DEPT-' . $today . '-' . str_pad($count, 3, '0', STR_PAD_LEFT);

        } while (Department::where('department_code', $departmentCode)->exists());

        // =========================
        // SAVE
        // =========================
        $data = $request->only(['title', 'is_active']);
        $data['department_code'] = $departmentCode;

        $department = $this->departments->create($data);

        return response()->json($department, 201);
    }

    // ================= SHOW =================
    public function show(Department $department)
    {
        return response()->json($department, 200);
    }

    // ================= UPDATE =================
    public function update(Request $request, Department $department)
    {
        $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'is_active' => 'boolean'
        ]);

        $updated = $this->departments->update($department, $request->all());

        return response()->json($updated, 200);
    }

    // ================= DELETE =================
    public function destroy(Department $department)
    {
        $this->departments->delete($department);

        return response()->json(null, 204);
    }
}
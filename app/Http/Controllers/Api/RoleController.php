<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Repositories\Contracts\RoleRepositoryInterface;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    protected RoleRepositoryInterface $roles;

    public function __construct(RoleRepositoryInterface $roles)
    {
        $this->roles = $roles;
    }

    // ================= LIST =================
    public function index()
    {
        return response()->json($this->roles->all(), 200);
    }

    // ================= CREATE =================
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'is_active' => 'boolean'
        ]);

        $data = $request->only(['title', 'is_active']);

        $role = $this->roles->create($data);

        return response()->json($role, 201);
    }

    // ================= SHOW =================
    public function show(Role $role)
    {
        return response()->json($role, 200);
    }

    // ================= UPDATE =================
public function update(Request $request, Role $role)
{
    $validated = $request->validate([
        'title' => 'sometimes|required|string|max:255',
        'is_active' => 'boolean'
    ]);

    $updated = $this->roles->update($role, $validated);

    return response()->json($updated, 200);
}

    // ================= DELETE =================
    public function destroy(Role $role)
    {
        $this->roles->delete($role);

        return response()->json(null, 204);
    }
}

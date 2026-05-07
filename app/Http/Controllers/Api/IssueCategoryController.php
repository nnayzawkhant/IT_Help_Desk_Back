<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\IssueCategory;
use App\Repositories\Contracts\IssueCategoryRepositoryInterface;
use Illuminate\Http\Request;

class IssueCategoryController extends Controller
{
    protected IssueCategoryRepositoryInterface $categories;

    public function __construct(IssueCategoryRepositoryInterface $categories)
    {
        $this->categories = $categories;
    }

    // ================= LIST =================
    public function index()
    {
        return response()->json($this->categories->all(), 200);
    }

    // ================= CREATE =================
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'is_active' => 'boolean'
        ]);

        $data = $request->only(['title', 'is_active']);

        $category = $this->categories->create($data);

        return response()->json($category, 201);
    }

    // ================= SHOW =================
    public function show(IssueCategory $category)
    {
        return response()->json($category, 200);
    }

    // ================= UPDATE =================
    public function update(Request $request, IssueCategory $category)
    {
        $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'is_active' => 'boolean'
        ]);

        $updated = $this->categories->update($category, $request->all());

        return response()->json($updated, 200);
    }

    // ================= DELETE =================
    public function destroy(IssueCategory $category)
    {
        $this->categories->delete($category);

        return response()->json(null, 204);
    }
}

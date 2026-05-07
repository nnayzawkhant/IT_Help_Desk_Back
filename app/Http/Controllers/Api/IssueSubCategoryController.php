<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\IssueSubCategory;
use App\Repositories\Contracts\IssueSubCategoryRepositoryInterface;
use Illuminate\Http\Request;

class IssueSubCategoryController extends Controller
{
    protected IssueSubCategoryRepositoryInterface $subcategories;

    public function __construct(IssueSubCategoryRepositoryInterface $subcategories)
    {
        $this->subcategories = $subcategories;
    }

    // ================= LIST =================
    public function index()
    {
        return response()->json($this->subcategories->all(), 200);
    }

    // ================= CREATE =================
    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:it_issue_categories,id',
            'title' => 'required|string|max:255',
            'is_active' => 'boolean'
        ]);

        $data = $request->only(['category_id', 'title', 'is_active']);

        $subcategory = $this->subcategories->create($data);

        return response()->json($subcategory, 201);
    }

    // ================= SHOW =================
    public function show(IssueSubCategory $subcategory)
    {
        return response()->json($subcategory, 200);
    }

    // ================= UPDATE =================
    public function update(Request $request, IssueSubCategory $subcategory)
    {
        $request->validate([
            'category_id' => 'sometimes|required|exists:it_issue_categories,id',
            'title' => 'sometimes|required|string|max:255',
            'is_active' => 'boolean'
        ]);

        $updated = $this->subcategories->update($subcategory, $request->all());

        return response()->json($updated, 200);
    }

    // ================= DELETE =================
    public function destroy(IssueSubCategory $subcategory)
    {
        $this->subcategories->delete($subcategory);

        return response()->json(null, 204);
    }
}

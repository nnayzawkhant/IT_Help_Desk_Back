<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Repositories\Contracts\KnowledgeBaseRepositoryInterface;
use Illuminate\Http\Request;

class KnowledgeBaseController extends Controller
{
    protected $kb;

    public function __construct(KnowledgeBaseRepositoryInterface $kb)
    {
        $this->kb = $kb;
    }

    public function index()
    {
        return response()->json($this->kb->all());
    }

    public function store(Request $request)
    {
        $s = $this->kb->create($request->only(['title','category_id','description','is_active']));
        return response()->json($s,201);
    }

    public function show($id)
    {
        $s = $this->kb->find($id);
        if (!$s) return response()->json(['message'=>'Not found'],404);
        return response()->json($s);
    }

    public function update(Request $request, $id)
    {
        $s = $this->kb->update($id, $request->all());
        if (!$s) return response()->json(['message'=>'Not found'],404);
        return response()->json($s);
    }

    public function destroy($id)
    {
        return response()->json(['deleted' => $this->kb->delete($id)]);
    }
}

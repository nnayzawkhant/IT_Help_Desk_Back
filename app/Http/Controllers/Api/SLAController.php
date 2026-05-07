<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Repositories\Contracts\SLARepositoryInterface;
use Illuminate\Http\Request;

class SLAController extends Controller
{
    protected $sla;

    public function __construct(SLARepositoryInterface $sla)
    {
        $this->sla = $sla;
    }

    public function index()
    {
        return response()->json($this->sla->all());
    }

    public function store(Request $request)
    {
        $s = $this->sla->create($request->only(['priority','response_hours','resolution_hours']));
        return response()->json($s,201);
    }

    public function show($id)
    {
        $s = $this->sla->find($id);
        if (!$s) return response()->json(['message'=>'Not found'],404);
        return response()->json($s);
    }

    public function update(Request $request, $id)
    {
        $s = $this->sla->update($id, $request->all());
        if (!$s) return response()->json(['message'=>'Not found'],404);
        return response()->json($s);
    }

    public function destroy($id)
    {
        return response()->json(['deleted' => $this->sla->delete($id)]);
    }
}

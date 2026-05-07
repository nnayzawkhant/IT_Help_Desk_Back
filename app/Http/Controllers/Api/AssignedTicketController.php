<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Repositories\Contracts\AssignedTicketRepositoryInterface;
use Illuminate\Http\Request;

class AssignedTicketController extends Controller
{
    protected $assigned;

    public function __construct(AssignedTicketRepositoryInterface $assigned)
    {
        $this->assigned = $assigned;
    }

    public function index()
    {
        return response()->json($this->assigned->all());
    }

    public function store(Request $request)
    {
        $s = $this->assigned->create($request->only(['title','assigned_id','ticket_id']));
        return response()->json($s,201);
    }

    public function show($id)
    {
        $s = $this->assigned->find($id);
        if (!$s) return response()->json(['message'=>'Not found'],404);
        return response()->json($s);
    }

    public function update(Request $request, $id)
    {
        $s = $this->assigned->update($id, $request->all());
        if (!$s) return response()->json(['message'=>'Not found'],404);
        return response()->json($s);
    }

    public function destroy($id)
    {
        return response()->json(['deleted' => $this->assigned->delete($id)]);
    }
}

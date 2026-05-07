<?php

namespace App\Repositories\Eloquent;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

abstract class BaseRepository
{
    protected Model $model;

    public function __construct(Model $model)
    {
        $this->model = $model;
    }

    // ================= CORE QUERY =================
    protected function query()
    {
        return $this->model->newQuery();
    }

    // ================= RELATION SUPPORT =================
    protected function withRelations()
    {
        return [];
    }

    // ================= GET ALL =================
    public function all(array $columns = ['*'])
    {
        return $this->query()
            ->with($this->withRelations())
            ->get($columns);
    }

    // ================= PAGINATION =================
    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return $this->query()
            ->with($this->withRelations())
            ->paginate($perPage);
    }

    // ================= FIND =================
    public function find($id, array $columns = ['*'])
    {
        return $this->query()
            ->with($this->withRelations())
            ->find($id, $columns);
    }

    // ================= CREATE =================
    public function create(array $data)
    {
        return $this->model->create($data);
    }

    // ================= UPDATE =================
    public function update(Model $model, array $data)
    {
        //dd($data); // ✅ DEBUGGING LINE - CHECK DATA STRUCTURE
        $model->update($data);
        //dd($model); // ✅ DEBUGGING LINE - CHECK MODEL AFTER UPDATE

        return $model->fresh($this->withRelations()); // ✅ THIS LINE FIX EVERYTHING
    }

    // ================= DELETE =================
    public function delete(Model $model)
    {
        return $model->delete();
    }
}

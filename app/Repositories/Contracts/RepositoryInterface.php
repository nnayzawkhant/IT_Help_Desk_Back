<?php

namespace App\Repositories\Contracts;

use Illuminate\Database\Eloquent\Model;

interface RepositoryInterface
{
    public function all(array $columns = ['*']);
    public function paginate(int $perPage = 15);
    public function find($id, array $columns = ['*']);
    public function create(array $data);

    // ✅ IMPORTANT
    public function update(Model $model, array $data);
    public function delete(Model $model);
}

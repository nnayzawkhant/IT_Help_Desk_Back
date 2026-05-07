<?php

namespace App\Repositories\Eloquent;

use App\Models\EmployeeRole;
use App\Repositories\Contracts\EmployeeRoleRepositoryInterface;
use App\Repositories\Eloquent\BaseRepository;

class EmployeeRoleRepository extends BaseRepository implements EmployeeRoleRepositoryInterface
{
    public function __construct(EmployeeRole $model)
    {
        parent::__construct($model);
    }
}

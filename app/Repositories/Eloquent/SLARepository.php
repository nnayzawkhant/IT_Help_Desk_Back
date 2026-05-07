<?php

namespace App\Repositories\Eloquent;

use App\Models\SLAConfig;
use App\Repositories\Contracts\SLARepositoryInterface;
use App\Repositories\Eloquent\BaseRepository;

class SLARepository extends BaseRepository implements SLARepositoryInterface
{
    public function __construct(SLAConfig $model)
    {
        parent::__construct($model);
    }
}

<?php

namespace App\Repositories\Eloquent;

use App\Models\KnowledgeBase;
use App\Repositories\Contracts\KnowledgeBaseRepositoryInterface;
use App\Repositories\Eloquent\BaseRepository;

class KnowledgeBaseRepository extends BaseRepository implements KnowledgeBaseRepositoryInterface
{
    public function __construct(KnowledgeBase $model)
    {
        parent::__construct($model);
    }
}

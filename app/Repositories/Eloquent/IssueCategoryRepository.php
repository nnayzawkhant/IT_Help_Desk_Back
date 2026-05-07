<?php

namespace App\Repositories\Eloquent;

use App\Models\IssueCategory;
use App\Repositories\Contracts\IssueCategoryRepositoryInterface;
use App\Repositories\Eloquent\BaseRepository;

class IssueCategoryRepository extends BaseRepository implements IssueCategoryRepositoryInterface
{
    public function __construct(IssueCategory $model)
    {
        parent::__construct($model);
    }

    protected function withRelations()
    {
        return [
            'subcategories'
        ];
    }
}

<?php

namespace App\Repositories\Eloquent;

use App\Models\IssueSubCategory;
use App\Repositories\Contracts\IssueSubCategoryRepositoryInterface;
use App\Repositories\Eloquent\BaseRepository;

class IssueSubCategoryRepository extends BaseRepository implements IssueSubCategoryRepositoryInterface
{
    public function __construct(IssueSubCategory $model)
    {
        parent::__construct($model);
    }

    protected function withRelations()
    {
        return [
            'category'
        ];
    }
}

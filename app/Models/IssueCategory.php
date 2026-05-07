<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\IssueSubCategory;

class IssueCategory extends Model
{
    protected $table = 'it_issue_categories';

    protected $fillable = [
        'title',
        'is_active',
    ];

    public function subcategories()
    {
        return $this->hasMany(IssueSubCategory::class, 'category_id');
    }
}

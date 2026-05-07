<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\IssueCategory;

class IssueSubCategory extends Model
{
    protected $table = 'it_issue_subcategories';

    protected $fillable = [
        'category_id',
        'title',
        'is_active',
    ];

    public function category()
    {
        return $this->belongsTo(IssueCategory::class, 'category_id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\IssueCategory;

class KnowledgeBase extends Model
{
    protected $table = 'it_knowledge_base';

    protected $fillable = [
        'title',
        'category_id',
        'description',
        'is_active',
    ];

    public function category()
    {
        return $this->belongsTo(IssueCategory::class, 'category_id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Auth\EmployeeUser;
use App\Models\IssueCategory;
use App\Models\IssueSubCategory;

class Ticket extends Model
{
    protected $table = 'it_tickets';

    protected $fillable = [
        'category_id',
        'subcategory_id',
        'created_by',
        'approved_by',
        'final_approved_by',
        'ticket_no',
        'title',
        'description',
        'status',
        'approved_at',
        'assigned_at',
        'started_at',
        'testing_at',
        'resolved_at',
        'cancelled_at',
    ];

    // ================= RELATIONS =================

    public function creator()
    {
        return $this->belongsTo(EmployeeUser::class, 'created_by');
    }

    public function approver()
    {
        return $this->belongsTo(EmployeeUser::class, 'approved_by');
    }

    public function finalApprover()
    {
        return $this->belongsTo(EmployeeUser::class, 'final_approved_by');
    }

    // 🔥 MANY ASSIGNED USERS
    public function assignedUsers()
    {
        return $this->belongsToMany(
            EmployeeUser::class,
            'it_ticket_assignments',
            'ticket_id',
            'user_id'
        )->withPivot(['is_primary', 'assigned_at'])
         ->withTimestamps();
    }

    public function category()
    {
        return $this->belongsTo(IssueCategory::class);
    }

    public function subcategory()
    {
        return $this->belongsTo(IssueSubCategory::class);
    }
}

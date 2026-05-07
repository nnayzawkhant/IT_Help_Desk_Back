<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Department;
use App\Models\Role;

class Employee extends Model
{
    protected $table = 'employees';

    protected $fillable = [
        'title',
        'employee_id',
        'email',
        'department_id',
        'job_title',
        'is_active',
        'phone',
        'password'
    ];

    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id');
    }

    public function roles()
    {
        return $this->belongsToMany(Role::class, 'it_help_desk_employee_role', 'employee_id', 'role_id');
    }
}

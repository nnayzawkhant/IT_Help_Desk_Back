<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Employee;

class Role extends Model
{
    protected $table = 'roles';

    protected $fillable = [
        'title',
        'is_active',
    ];

    public function employees()
    {
        return $this->belongsToMany(Employee::class, 'it_help_desk_employee_role');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Employee;

class Department extends Model
{
    protected $table = 'departments';

    protected $fillable = [
        'title',
        'department_code',
        'is_active',
    ];

    public function employees()
    {
        return $this->hasMany(Employee::class);
    }
}

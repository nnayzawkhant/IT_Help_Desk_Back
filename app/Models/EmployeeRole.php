<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeRole extends Model
{
    protected $table = 'it_help_desk_employee_role';

    public $timestamps = false;

    protected $fillable = [
        'role_id',
        'employee_id',
    ];
}

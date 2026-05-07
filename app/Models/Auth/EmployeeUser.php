<?php

namespace App\Models\Auth;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;

class EmployeeUser extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $table = 'employees';

    protected $fillable = [
        'title',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function roles()
    {
        return $this->belongsToMany(
            \App\Models\Role::class,
            'it_help_desk_employee_role',
            'employee_id',
            'role_id'
        );
    }

    public function hasRole($role): bool
    {
        return $this->roles()
            ->where('title', $role)
            ->exists();
    }
}

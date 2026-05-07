<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Employee;
use App\Models\ITHelpDeskTicket;

class AssignedTicket extends Model
{
    protected $table = 'it_help_desk_assigned_ticket';

    protected $fillable = [
        'title',
        'assigned_id',
        'ticket_id',
    ];

    public function assigned()
    {
        return $this->belongsTo(Employee::class, 'assigned_id');
    }

    public function ticket()
    {
        return $this->belongsTo(ITHelpDeskTicket::class, 'ticket_id');
    }
}

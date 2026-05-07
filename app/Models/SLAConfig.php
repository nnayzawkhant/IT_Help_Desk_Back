<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SLAConfig extends Model
{
    protected $table = 'it_sla_config';

    protected $fillable = [
        'priority',
        'response_hours',
        'resolution_hours',
    ];
}

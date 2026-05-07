<?php

namespace App\Repositories\Eloquent;

use App\Models\AssignedTicket;
use App\Repositories\Contracts\AssignedTicketRepositoryInterface;
use App\Repositories\Eloquent\BaseRepository;

class AssignedTicketRepository extends BaseRepository implements AssignedTicketRepositoryInterface
{
    public function __construct(AssignedTicket $model)
    {
        parent::__construct($model);
    }
}

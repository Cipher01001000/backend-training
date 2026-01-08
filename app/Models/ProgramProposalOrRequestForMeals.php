<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProgramProposalOrRequestForMeals extends BaseModel
{
    protected $fillable = [
        'disbursement_uuid',
        'description',
        'status',
        'created_by'
    ];
}

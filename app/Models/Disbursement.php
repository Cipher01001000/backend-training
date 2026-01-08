<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Disbursement extends BaseModel
{
   protected $fillable = [
        'name',
        'description',
        'status',
        'type',
        'start_date',
        'due_date',
        'end_date',
        'created_by'
    ];
}

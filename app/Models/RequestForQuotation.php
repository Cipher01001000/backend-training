<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RequestForQuotation extends BaseModel
{
    protected $fillable = [
        'disbursement_uuid',
        'rfq_qty',
        'description',
        'status',
        'created_by'
    ];
}

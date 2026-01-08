<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AbstractOfQuotation extends BaseModel
{

    protected $fillable = [
        'rfq_uuid',
        'description',
        'status',
        'created_by'
    ];
}

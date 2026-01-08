<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Resolution extends BaseModel
{
    protected $fillable = [
        'abstract_uuid',
        'description',
        'status',
        'created_by'
    ];
}

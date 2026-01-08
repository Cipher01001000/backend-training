<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DisbursementPreset extends BaseModel
{
    protected $fillable = [
        'name',
        'purchase_request',
        'service_contract',
        'official_receipt',
        'request_for_quotation',
        'abstract_of_quotation',
        'resolution',
        'inspection_and_acceptance_report',
        'attendance',
        'philgeps_posting',
        'tax_exemption_certificate',
        'program_proposal_or_request_for_meal',
        'budgetary_requirements',
        'minutes_of_meeting_or_programme',
        'picture',
        'statement_of_account',
        'special_order_or_memo',
        'created_by'
    ];
}

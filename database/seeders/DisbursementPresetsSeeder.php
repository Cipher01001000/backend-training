<?php

namespace Database\Seeders;

use App\Models\DisbursementPreset;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DisbursementPresetsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $presets = [
            [
                'name' => 'hotel',
                'purchase_request' => 1,
                'service_contract' => 1,
                'official_receipt' => 0,
                'request_for_quotation' => 1,
                'abstract_of_quotation' => 1,
                'resolution' => 1,
                'inspection_and_acceptance_report' => 1,
                'attendance' => 1,
                'philgeps_posting' => 1,
                'tax_exemption_certificate' => 1,
                'program_proposal_or_request_for_meal' => 1,
                'budgetary_requirements' => 1,
                'minutes_of_meeting_or_programme' => 1,
                'picture' => 1,
                'statement_of_account' => 1,
                'special_order_or_memo' => 1,
            ],
            [
                'name' => 'training_kit',
                'purchase_request' => 1,
                'service_contract' => 1,
                'official_receipt' => 0,
                'request_for_quotation' => 1,
                'abstract_of_quotation' => 1,
                'resolution' => 1,
                'inspection_and_acceptance_report' => 1,
                'attendance' => 0,
                'philgeps_posting' => 0,
                'tax_exemption_certificate' => 0,
                'program_proposal_or_request_for_meal' => 1,
                'budgetary_requirements' => 1,
                'minutes_of_meeting_or_programme' => 1,
                'picture' => 0,
                'statement_of_account' => 0,
                'special_order_or_memo' => 0,
            ],
            [
                'name' => 'van_or_bus_rental',
                'purchase_request' => 1,
                'service_contract' => 1,
                'official_receipt' => 0,
                'request_for_quotation' => 1,
                'abstract_of_quotation' => 1,
                'resolution' => 1,
                'inspection_and_acceptance_report' => 1,
                'attendance' => 0,
                'philgeps_posting' => 0,
                'tax_exemption_certificate' => 0,
                'program_proposal_or_request_for_meal' => 1,
                'budgetary_requirements' => 1,
                'minutes_of_meeting_or_programme' => 1,
                'picture' => 0,
                'statement_of_account' => 1,
                'special_order_or_memo' => 1,
            ],
            [
                'name' => 'other',
                'purchase_request' => 1,
                'service_contract' => 0,
                'official_receipt' => 1,
                'request_for_quotation' => 0,
                'abstract_of_quotation' => 0,
                'resolution' => 0,
                'inspection_and_acceptance_report' => 1,
                'attendance' => 1,
                'philgeps_posting' => 0,
                'tax_exemption_certificate' => 0,
                'program_proposal_or_request_for_meal' => 1,
                'budgetary_requirements' => 0,
                'minutes_of_meeting_or_programme' => 1,
                'picture' => 1,
                'statement_of_account' => 0,
                'special_order_or_memo' => 1,
            ],
        ];

        foreach ($presets as $preset) {
            DisbursementPreset::create(array_merge($preset, [
                'uuid' => (string) Str::uuid(),
                'created_by' => (string) Str::uuid()
            ]));
        }
    }
}

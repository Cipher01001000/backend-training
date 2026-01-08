<?php

namespace App\Http\Controllers;

use App\Http\Resources\DisbursementResource;
use App\Models\AbstractOfQuotation;
use App\Models\Attendance;
use App\Models\BudgetaryRequirements;
use App\Models\Disbursement;
use App\Models\DisbursementPreset;
use App\Models\InspectionAndAcceptanceReport;
use App\Models\MinutesOfMeetingOrProgramme;
use App\Models\OfficialReceipt;
use App\Models\PhilgepsPosting;
use App\Models\Picture;
use App\Models\ProgramProposalOrRequestForMeals;
use App\Models\PurchaseRequest;
use App\Models\RequestForQuotation;
use App\Models\Resolution;
use App\Models\ServiceContract;
use App\Models\SpecialOrderOrMemo;
use App\Models\StatementOfAccount;
use App\Models\TaxExemptionCertificate;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class DisbursementController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $disbursement = Disbursement::all();
        return response()->json([
            'data' => DisbursementResource::collection($disbursement)
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $user = $request->user();
        $validated = $request->validate([
            'name'        => 'required|string',
            'description' => 'nullable|string',
            'status'      => 'required|string',
            'type'        => 'required|string',
            'start_date'  => 'nullable|date',
            'due_date'    => 'nullable|date',
            'end_date'    => 'nullable|date',
        ]);

        return DB::transaction(function () use ($validated, $user) {

            $preset = DisbursementPreset::where('name', $validated['type'])->first();

            if (! $preset) {
                return response()->json([
                    'message' => 'No Presets found for this type',
                ], 404);
            }

            $created = [];

            // DISBURSEMENT
            $disbursement = Disbursement::create([
                ...$validated,
                'created_by' => $user->uuid,
            ]);

            $created['disbursement'] = $disbursement;

            // PURCHASE REQUEST
            if ($preset->purchase_request) {
                $created['purchase_request'] = PurchaseRequest::create([
                    'disbursement_uuid' => $disbursement->uuid,
                    'status' => 'pending',
                    'created_by' => $user->uuid,
                ]);
            }

            // SERVICE CONTRACT
            if ($preset->service_contract) {
                $created['service_contract'] = ServiceContract::create([
                    'disbursement_uuid' => $disbursement->uuid,
                    'status' => 'pending',
                    'created_by' => $user->uuid,
                ]);
            }

            // OFFICIAL RECEIPT
            if ($preset->official_receipt) {
                $created['official_receipt'] = OfficialReceipt::create([
                    'disbursement_uuid' => $disbursement->uuid,
                    'status' => 'pending',
                    'created_by' => $user->uuid,
                ]);
            }

            // REQUEST FOR QUOTATION
            if ($preset->request_for_quotation) {
                $rfq = RequestForQuotation::create([
                    'rfq_qty' => 3,
                    'disbursement_uuid' => $disbursement->uuid,
                    'status' => 'pending',
                    'created_by' => $user->uuid,
                ]);

                $created['request_for_quotation'] = $rfq;
            }
            
            // ABSTRACT OF QUOTATION
            if ($preset->abstract_of_quotation && isset($rfq)) {
                $abstract = AbstractOfQuotation::create([
                    'rfq_uuid' => $rfq->uuid,
                    'status' => 'pending',
                    'created_by' => $user->uuid,
                ]);

                $created['abstract_of_quotation'] = $abstract;
            }

            // RESOLUTION
            if ($preset->resolution && isset($abstract)) {
                $created['resolution'] = Resolution::create([
                    'abstract_uuid' => $abstract->uuid,
                    'status' => 'pending',
                    'created_by' => $user->uuid,
                ]);
            }

            // INSPECTION & ACCEPTANCE REPORT
            if ($preset->inspection_and_acceptance_report) {
                $created['inspection_and_acceptance_report'] =
                    InspectionAndAcceptanceReport::create([
                        'disbursement_uuid' => $disbursement->uuid,
                        'status' => 'pending',
                        'created_by' => $user->uuid,
                    ]);
            }

            // ATTENDANCE
            if ($preset->attendance) {
                $created['attendance'] = Attendance::create([
                    'disbursement_uuid' => $disbursement->uuid,
                    'status' => 'pending',
                    'created_by' => $user->uuid,
                ]);
            }

            // PHILGEPS POSTING
            if ($preset->philgeps_posting) {
                $created['philgeps_posting'] = PhilgepsPosting::create([
                    'disbursement_uuid' => $disbursement->uuid,
                    'status' => 'pending',
                    'created_by' => $user->uuid,
                ]);
            }

            // TAX EXEMPTION CERTIFICATE
            if ($preset->tax_exemption_certificate) {
                $created['tax_exemption_certificate'] =
                    TaxExemptionCertificate::create([
                        'disbursement_uuid' => $disbursement->uuid,
                        'status' => 'pending',
                        'created_by' => $user->uuid,
                    ]);
            }

            // PROGRAM PROPOSAL / MEALS
            if ($preset->program_proposal_or_request_for_meal) {
                $created['program_proposal_or_request_for_meal'] =
                    ProgramProposalOrRequestForMeals::create([
                        'disbursement_uuid' => $disbursement->uuid,
                        'status' => 'pending',
                        'created_by' => $user->uuid,
                    ]);
            }
            
            // BUDGETARY REQUIREMENTS
            if ($preset->budgetary_requirements) {
                $created['budgetary_requirements'] =
                    BudgetaryRequirements::create([
                        'disbursement_uuid' => $disbursement->uuid,
                        'status' => 'pending',
                        'created_by' => $user->uuid,
                    ]);
            }

            // MINUTES OF MEETING / PROGRAMME
            if ($preset->minutes_of_meeting_or_programme) {
                $created['minutes_of_meeting_or_programme'] =
                    MinutesOfMeetingOrProgramme::create([
                        'disbursement_uuid' => $disbursement->uuid,
                        'status' => 'pending',
                        'created_by' => $user->uuid,
                    ]);
            }

            // PICTURES
            if ($preset->picture) {
                $created['picture'] = Picture::create([
                    'disbursement_uuid' => $disbursement->uuid,
                    'status' => 'pending',
                    'created_by' => $user->uuid,
                ]);
            }
            
            // STATEMENT OF ACCOUNT
            if ($preset->statement_of_account) {
                $created['statement_of_account'] =
                    StatementOfAccount::create([
                        'disbursement_uuid' => $disbursement->uuid,
                        'status' => 'pending',
                        'created_by' => $user->uuid,
                    ]);
            }

            
            // SPECIAL ORDER / MEMO
            if ($preset->special_order_or_memo) {
                $created['special_order_or_memo'] =
                    SpecialOrderOrMemo::create([
                        'disbursement_uuid' => $disbursement->uuid,
                        'status' => 'pending',
                        'created_by' => $user->uuid,
                    ]);
            }

            return response()->json([
                'message' => 'Disbursement created successfully',
                'data' => $created,
            ], 201);
        });


    }

    /**
     * Display the specified resource.
     */
    public function show(string $uuid)
    {
        $disbursementData = DB::table('disbursements')
            ->leftJoin('purchase_requests', 'purchase_requests.disbursement_uuid', 'disbursements.uuid')
            ->leftJoin('service_contracts', 'service_contracts.disbursement_uuid', 'disbursements.uuid')
            ->leftJoin('official_receipts', 'official_receipts.disbursement_uuid', 'disbursements.uuid')
            ->leftJoin('request_for_quotations', 'request_for_quotations.disbursement_uuid', 'disbursements.uuid')
            ->leftJoin('abstract_of_quotations', 'abstract_of_quotations.rfq_uuid', 'request_for_quotations.uuid')
            ->leftJoin('resolutions', 'resolutions.abstract_uuid', 'abstract_of_quotations.uuid')
            ->leftJoin('inspection_and_acceptance_reports', 'inspection_and_acceptance_reports.disbursement_uuid', 'disbursements.uuid')
            ->leftJoin('attendances', 'attendances.disbursement_uuid', 'disbursements.uuid')
            ->leftJoin('philgeps_postings', 'philgeps_postings.disbursement_uuid', 'disbursements.uuid')
            ->leftJoin('tax_exemption_certificates', 'tax_exemption_certificates.disbursement_uuid', 'disbursements.uuid')
            ->leftJoin('program_proposal_or_request_for_meals', 'program_proposal_or_request_for_meals.disbursement_uuid', 'disbursements.uuid')
            ->leftJoin('budgetary_requirements', 'budgetary_requirements.disbursement_uuid', 'disbursements.uuid')
            ->leftJoin('minutes_of_meeting_or_programmes', 'minutes_of_meeting_or_programmes.disbursement_uuid', 'disbursements.uuid')
            ->leftJoin('pictures', 'pictures.disbursement_uuid', 'disbursements.uuid')
            ->leftJoin('statement_of_accounts', 'statement_of_accounts.disbursement_uuid', 'disbursements.uuid')
            ->leftJoin('special_order_or_memos', 'special_order_or_memos.disbursement_uuid', 'disbursements.uuid')
            ->where('disbursements.uuid', $uuid)
            ->select([
                'disbursements.name',
                'disbursements.status',
                'disbursements.type',

                'purchase_requests.uuid as purchase_request_uuid',
                'purchase_requests.status as purchase_request_status',

                'service_contracts.uuid as service_contract_uuid',
                'service_contracts.status as service_contract_status',

                'official_receipts.uuid as official_receipt_uuid',
                'official_receipts.status as official_receipt_status',

                'request_for_quotations.uuid as request_for_quotation_uuid',
                'request_for_quotations.status as request_for_quotation_status',

                'abstract_of_quotations.uuid as abstract_of_quotation_uuid',
                'abstract_of_quotations.status as abstract_of_quotation_status',

                'resolutions.uuid as resolution_uuid',
                'resolutions.status as resolution_status',

                'inspection_and_acceptance_reports.uuid as iar_uuid',
                'inspection_and_acceptance_reports.status as iar_status',

                'attendances.uuid as attendance_uuid',
                'attendances.status as attendance_status',

                'philgeps_postings.uuid as philgeps_uuid',
                'philgeps_postings.status as philgeps_status',

                'tax_exemption_certificates.uuid as tax_exemption_uuid',
                'tax_exemption_certificates.status as tax_exemption_status',

                'program_proposal_or_request_for_meals.uuid as program_meals_uuid',
                'program_proposal_or_request_for_meals.status as program_meals_status',

                'budgetary_requirements.uuid as budgetary_uuid',
                'budgetary_requirements.status as budgetary_status',

                'minutes_of_meeting_or_programmes.uuid as minutes_uuid',
                'minutes_of_meeting_or_programmes.status as minutes_status',

                'pictures.uuid as pictures_uuid',
                'pictures.status as pictures_status',

                'statement_of_accounts.uuid as soa_uuid',
                'statement_of_accounts.status as soa_status',

                'special_order_or_memos.uuid as special_order_uuid',
                'special_order_or_memos.status as special_order_status',
            ])
            ->first();

        if (! $disbursementData) {
            return response()->json([
                'message' => 'Disbursement not found',
            ], 404);
        }

        // Build the response array
        $response = [
            'disbursement' => [
                'name' => $disbursementData->name,
                'status' => $disbursementData->status,
                'type' => $disbursementData->type,
            ],
            'documents' => [
                'purchase_request' => $disbursementData->purchase_request_uuid
                    ? ['uuid' => $disbursementData->purchase_request_uuid, 'status' => $disbursementData->purchase_request_status]
                    : null,

                'service_contract' => $disbursementData->service_contract_uuid
                    ? ['uuid' => $disbursementData->service_contract_uuid, 'status' => $disbursementData->service_contract_status]
                    : null,

                'official_receipt' => $disbursementData->official_receipt_uuid
                    ? ['uuid' => $disbursementData->official_receipt_uuid, 'status' => $disbursementData->official_receipt_status]
                    : null,

                'request_for_quotation' => $disbursementData->request_for_quotation_uuid
                    ? ['uuid' => $disbursementData->request_for_quotation_uuid, 'status' => $disbursementData->request_for_quotation_status]
                    : null,

                'abstract_of_quotation' => $disbursementData->abstract_of_quotation_uuid
                    ? ['uuid' => $disbursementData->abstract_of_quotation_uuid, 'status' => $disbursementData->abstract_of_quotation_status]
                    : null,

                'resolution' => $disbursementData->resolution_uuid
                    ? ['uuid' => $disbursementData->resolution_uuid, 'status' => $disbursementData->resolution_status]
                    : null,

                'inspection_and_acceptance_report' => $disbursementData->iar_uuid
                    ? ['uuid' => $disbursementData->iar_uuid, 'status' => $disbursementData->iar_status]
                    : null,

                'attendance' => $disbursementData->attendance_uuid
                    ? ['uuid' => $disbursementData->attendance_uuid, 'status' => $disbursementData->attendance_status]
                    : null,

                'philgeps_posting' => $disbursementData->philgeps_uuid
                    ? ['uuid' => $disbursementData->philgeps_uuid, 'status' => $disbursementData->philgeps_status]
                    : null,

                'tax_exemption_certificate' => $disbursementData->tax_exemption_uuid
                    ? ['uuid' => $disbursementData->tax_exemption_uuid, 'status' => $disbursementData->tax_exemption_status]
                    : null,

                'program_proposal_or_request_for_meals' => $disbursementData->program_meals_uuid
                    ? ['uuid' => $disbursementData->program_meals_uuid, 'status' => $disbursementData->program_meals_status]
                    : null,

                'budgetary_requirements' => $disbursementData->budgetary_uuid
                    ? ['uuid' => $disbursementData->budgetary_uuid, 'status' => $disbursementData->budgetary_status]
                    : null,

                'minutes_of_meeting_or_programme' => $disbursementData->minutes_uuid
                    ? ['uuid' => $disbursementData->minutes_uuid, 'status' => $disbursementData->minutes_status]
                    : null,

                'pictures' => $disbursementData->pictures_uuid
                    ? ['uuid' => $disbursementData->pictures_uuid, 'status' => $disbursementData->pictures_status]
                    : null,

                'statement_of_account' => $disbursementData->soa_uuid
                    ? ['uuid' => $disbursementData->soa_uuid, 'status' => $disbursementData->soa_status]
                    : null,

                'special_order_or_memo' => $disbursementData->special_order_uuid
                    ? ['uuid' => $disbursementData->special_order_uuid, 'status' => $disbursementData->special_order_status]
                    : null,
            ],
        ];

        return response()->json([
            'message' => 'Disbursement retrieved successfully',
            'data' => $response,
        ], 200);
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $uuid)
    {
        $disbursement = Disbursement::where('uuid', $uuid)->first();

        if (!$disbursement) {
            return response()->json(['message' => 'Disbursement not found'], 404);
        }

        $disbursement->update($request->all());

        return (new DisbursementResource($disbursement))
            ->additional(['message' => 'Disbursement updated successfully']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $uuid)
    {
        $disbursement = Disbursement::where('uuid', $uuid)->first();

        if (!$disbursement) {
            return response()->json(['message' => 'Disbursement not found'], 404);
        }

        $disbursement->delete(); // soft delete

        return response()->json(['message' => 'Disbursement deleted successfully']);
    }

    /**
     * Restore a soft-deleted disbursement.
     */
    public function restore(string $uuid)
    {
        $disbursement = Disbursement::onlyTrashed()->where('uuid', $uuid)->first();

        if (!$disbursement) {
            return response()->json(['message' => 'Disbursement not found in trash'], 404);
        }

        $disbursement->restore();

        return response()->json(['message' => 'Disbursement restored successfully']);
    }
}

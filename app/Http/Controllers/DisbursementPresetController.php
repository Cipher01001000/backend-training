<?php

namespace App\Http\Controllers;

use App\Http\Resources\DisbursementPresetResource;
use App\Models\DisbursementPreset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DisbursementPresetController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $disbursementPreset = DisbursementPreset::all();
        return response()->json([
            'message' => 'Disbursement Preset retrieved successfully',
            'data' => DisbursementPresetResource::collection($disbursementPreset)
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
            'purchase_request'      => 'boolean',
            'service_contract'      => 'boolean',
            'official_receipt'      => 'boolean',
            'request_for_quotation'      => 'boolean',
            'resolution'      => 'boolean',
            'inspection_and_acceptance_report'      => 'boolean',
            'attendance'      => 'boolean',
            'philgeps_posting'      => 'boolean',
            'tax_exemption_certificate'      => 'boolean',
            'program_proposal_or_request_for_meal'      => 'boolean',
            'budgetary_requirements'      => 'boolean',
            'minutes_of_meeting_or_programme'      => 'boolean',
            'picture'      => 'boolean',
            'statement_of_account'      => 'boolean',
            'special_order_or_memo'      => 'boolean'
        ]);

        $disbursementPreset = DisbursementPreset::create([
                ...$validated,
                'created_by' => $user->uuid,
            ]);

        return response()->json([
            'message' => 'Disbursement Preset created successfully',
            'data' => new DisbursementPresetResource($disbursementPreset)
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $uuid)
    {
        $disbursementPreset = DisbursementPreset::where('uuid', $uuid)
            ->get();

        if (! $disbursementPreset) {
            return response()->json([
                'message' => 'Disbursement Preset not found',
            ], 404);
        }

        return response()->json([
            'message' => 'Disbursement Preset retrieved successfully',
            'data' => DisbursementPresetResource::collection($disbursementPreset)
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $uuid)
    {
        $disbursementPreset = DisbursementPreset::where('uuid', $uuid)->first();
        if (! $disbursementPreset) {
            return response()->json([
                'message' => 'Disbursement Preset not found',
            ], 404);
        }

        $disbursementPreset->update($request->all());

        return response()->json([
            'message' => 'Disbursement Preset updated successfully',
            'data' => new DisbursementPresetResource($disbursementPreset),
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $uuid)
    {
        $disbursementPreset = DisbursementPreset::where('uuid', $uuid)->first();

        if (!$disbursementPreset) {
            return response()->json(['message' => 'Disbursement Preset not found'], 404);
        }

        $disbursementPreset->delete(); // soft delete

        return response()->json(['message' => 'Disbursement Preset deleted successfully']);
    }

    /**
     * Restore a soft-deleted disbursement.
     */
    public function restore(string $uuid)
    {
        $disbursementPreset = DisbursementPreset::onlyTrashed()->where('uuid', $uuid)->first();

        if (!$disbursementPreset) {
            return response()->json(['message' => 'Disbursement Preset not found in trash'], 404);
        }

        $disbursementPreset->restore();

        return response()->json(['message' => 'Disbursement Preset restored successfully']);
    }
}

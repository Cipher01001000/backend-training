<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('disbursement_presets', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('name');
            $table->string('description')->nullable();
            // Boolean columns
            $table->boolean('purchase_request')->default(true);
            $table->boolean('service_contract')->default(false);
            $table->boolean('official_receipt')->default(false);
            $table->boolean('request_for_quotation')->default(false);
            $table->boolean('abstract_of_quotation')->default(false);
            $table->boolean('resolution')->default(false);
            $table->boolean('inspection_and_acceptance_report')->default(true);
            $table->boolean('attendance')->default(true);
            $table->boolean('philgeps_posting')->default(false);
            $table->boolean('tax_exemption_certificate')->default(false);
            $table->boolean('program_proposal_or_request_for_meal')->default(true);
            $table->boolean('budgetary_requirements')->default(false);
            $table->boolean('minutes_of_meeting_or_programme')->default(true);
            $table->boolean('picture')->default(true);
            $table->boolean('statement_of_account')->default(false);
            $table->boolean('special_order_or_memo')->default(false);
            $table->uuid('created_by');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('disbursement_presets');
    }
};

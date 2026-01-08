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
        Schema::create('program_proposal_or_request_for_meals', function (Blueprint $table) {
            $table->id();
            $table->uuid();
            $table->uuid('disbursement_uuid')->references('uuid')->on('disbursements');
            $table->string('description')->nullable();
            $table->string('status');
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
        Schema::dropIfExists('program_proposal_or_request_for_meals');
    }
};

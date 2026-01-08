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
        Schema::create('abstract_of_quotations', function (Blueprint $table) {
            $table->id();
            $table->uuid();
            $table->uuid('rfq_uuid')->references('uuid')->on('request_for_quotations');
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
        Schema::dropIfExists('abstract_of_quotations');
    }
};

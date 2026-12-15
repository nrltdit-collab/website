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
        Schema::create('pre_qualification_submissions', function (Blueprint $table) {
            $table->id();
            $table->string('amount');
            $table->string('purpose');
            $table->string('time_in_business');
            $table->string('monthly_revenue');
            $table->string('credit_score');
            $table->string('entity_type');
            $table->string('industry');
            $table->string('business_name');
            $table->string('full_name');
            $table->string('email');
            $table->string('phone');
            $table->string('estimated_range')->nullable();
            $table->string('recommended_program')->nullable();
            $table->string('source_url')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pre_qualification_submissions');
    }
};

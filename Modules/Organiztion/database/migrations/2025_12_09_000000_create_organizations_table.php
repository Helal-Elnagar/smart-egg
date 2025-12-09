<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('organizations', function (Blueprint $table) {
            $table->id();
            $table->string('account_type');
            $table->string('full_name');
            $table->string('mobile_number')->unique();
            $table->string('email')->unique();
            $table->string('password');
            $table->string('establishment_name');
            $table->string('commercial_registration_number');
            $table->date('registration_issue_date');
            $table->date('registration_expiry_date');
            $table->string('tax_number');
            $table->string('legal_agent_name');
            $table->foreignId('region_id')->nullable()->constrained('regions')->nullOnDelete();
            $table->foreignId('city_id')->nullable()->constrained('cities')->nullOnDelete();
            $table->boolean('otp_verified')->default(false);
            $table->string('account_status')->default('pending');
            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('organizations');
    }
};

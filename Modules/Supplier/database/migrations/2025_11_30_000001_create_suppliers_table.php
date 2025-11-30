<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('suppliers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('phone')->unique();
            $table->string('password');
            $table->string('account_type'); // farm, factory, supplier
            $table->json('product_types')->nullable(); // multiple selection

            $table->string('commercial_registration_number')->nullable();
            $table->date('commercial_issue_date')->nullable();
            $table->date('commercial_expiry_date')->nullable();
            // media handled via Spatie MediaLibrary

            $table->string('tax_number')->nullable();

            $table->string('municipality_license_number')->nullable();
            $table->date('municipality_issue_date')->nullable();
            $table->date('municipality_expiry_date')->nullable();
            // media handled via Spatie MediaLibrary

            $table->unsignedBigInteger('region_id')->nullable();
            $table->unsignedBigInteger('city_id')->nullable();
            $table->string('map_location')->nullable();

            $table->string('bank_name')->nullable();
            $table->string('beneficiary_name')->nullable();
            $table->string('account_number')->nullable();
            $table->string('iban')->nullable();

            $table->string('review_status')->default('pending'); // pending, approved, rejected
            $table->boolean('is_active')->default(false);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('suppliers');
    }
};

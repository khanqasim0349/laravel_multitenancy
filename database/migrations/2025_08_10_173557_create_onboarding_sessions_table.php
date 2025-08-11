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
        Schema::connection('landlord')->create('onboarding_sessions', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->string('email')->unique();
            $table->string('password')->nullable(); // hashed
            $table->string('company_name')->nullable();
            $table->string('subdomain')->nullable()->unique();
            $table->string('billing_name')->nullable();
            $table->text('billing_address')->nullable();
            $table->string('billing_country')->nullable();
            $table->string('billing_phone')->nullable();
            $table->unsignedBigInteger('status_id')->default(1)->comment('FK to statuses');
            $table->string('resume_token')->unique();
            $table->timestamps();

            $table->foreign('status_id')->references('id')->on('statuses')->cascadeOnUpdate()->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::connection('landlord')->dropIfExists('onboarding_sessions');
    }
};

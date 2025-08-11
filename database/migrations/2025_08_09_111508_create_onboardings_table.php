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
        Schema::create('onboardings', function (Blueprint $table) {
            $table->id();
            $table->string('company_name');
            $table->string('subdomain')->unique();
            $table->string('admin_name');
            $table->string('admin_email')->unique();
            $table->string('plan')->nullable();
            $table->unsignedBigInteger('status_id')
                ->comment('FK to statuses table: 1 = pending, 2 = provisioning, 3 = completed, 4 = failed');
            $table->foreign('status_id')
                ->references('id')
                ->on('statuses')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('onboardings');
    }
};

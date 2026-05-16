<?php
// File: database/migrations/2024_01_01_000005_create_referrals_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('referrals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('incident_id')->constrained()->onDelete('cascade');
            $table->foreignId('referred_by')->constrained('users')->onDelete('cascade'); // ✅ Added referred_by column
            $table->string('agency_name');
            $table->string('agency_contact')->nullable();
            $table->text('referral_reason');
            $table->text('summary')->nullable(); // ✅ Made nullable per your new code
            $table->string('document_path')->nullable();
            $table->enum('status', ['pending', 'accepted', 'completed'])->default('pending');
            $table->text('agency_feedback')->nullable(); // ✅ Added agency feedback field
            $table->timestamp('referred_at')->nullable(); // ✅ Made nullable for flexibility
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('referrals');
    }
};

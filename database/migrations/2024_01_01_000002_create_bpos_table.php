<?php
// File: database/migrations/2024_01_01_000002_create_bpos_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('bpos', function (Blueprint $table) {
            $table->id();
            $table->string('bpo_number')->unique();
            $table->foreignId('incident_id')->constrained()->onDelete('cascade');
            $table->foreignId('issued_by')->constrained('users')->onDelete('cascade');
            $table->string('respondent_name');
            $table->text('respondent_address');
            $table->string('petitioner_name');
            $table->text('petitioner_address');
            $table->text('protection_orders');
            $table->date('effective_date');
            $table->date('expiry_date');
            $table->enum('status', ['active', 'expired', 'revoked'])->default('active');
            $table->text('conditions')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('bpos');
    }
};
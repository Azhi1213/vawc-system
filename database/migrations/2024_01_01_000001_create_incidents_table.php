<?php
// File: database/migrations/2024_01_01_000001_create_incidents_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('incidents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('incident_type');
            $table->text('description');
            $table->string('location');
            $table->string('image_path')->nullable();
            $table->enum('status', ['pending', 'in_review', 'resolved', 'referred'])->default('pending');
            $table->text('status_notes')->nullable();
            $table->datetime('incident_date');
            $table->foreignId('assigned_to')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('incidents');
    }
};
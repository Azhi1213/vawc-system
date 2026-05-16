<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('referrals', function (Blueprint $table) {
            if (!Schema::hasColumn('referrals', 'referral_date')) {
                $table->dateTime('referral_date')->nullable()->after('status');
            }
        });
    }

    public function down()
    {
        Schema::table('referrals', function (Blueprint $table) {
            if (Schema::hasColumn('referrals', 'referral_date')) {
                $table->dropColumn('referral_date');
            }
        });
    }
};
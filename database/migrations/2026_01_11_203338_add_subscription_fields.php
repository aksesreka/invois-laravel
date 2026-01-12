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
        Schema::table('payments', function (Blueprint $table) {
            $table->string('billing_cycle')->nullable()->after('tier_plan'); // 'monthly' or 'yearly'
        });

        Schema::table('businesses', function (Blueprint $table) {
            $table->timestamp('subscription_expires_at')->nullable()->after('tier');
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn('billing_cycle');
        });
        Schema::table('businesses', function (Blueprint $table) {
            $table->dropColumn('subscription_expires_at');
        });
    }
};

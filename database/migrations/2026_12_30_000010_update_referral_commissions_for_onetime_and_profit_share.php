<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('referral_commissions', function (Blueprint $table) {
            $table->string('period_key', 20)->default('onetime')->after('level');
            $table->foreignId('daily_profit_id')->nullable()->after('package_request_id')
                ->constrained('daily_profits')->nullOnDelete();
        });

        Schema::table('referral_commissions', function (Blueprint $table) {
            $table->dropUnique('ref_comm_unique');
            $table->unique(
                ['package_request_id', 'beneficiary_id', 'payout_type', 'level', 'period_key'],
                'ref_comm_period_unique'
            );
        });

        // Update section title to reflect unified Referral Commission structure
        DB::table('site_settings')
            ->where('key', 'payouts_section_title')
            ->where('value', '২. মার্কেটিং পে-আউট (Marketing Payout)')
            ->update([
                'value' => '২. রেফার কমিশন (Referral Commission)',
                'updated_at' => now(),
            ]);
        Cache::forget('site_settings_map');
    }

    public function down(): void
    {
        Schema::table('referral_commissions', function (Blueprint $table) {
            $table->dropUnique('ref_comm_period_unique');
            $table->unique(
                ['package_request_id', 'beneficiary_id', 'payout_type', 'level'],
                'ref_comm_unique'
            );
            $table->dropConstrainedForeignId('daily_profit_id');
            $table->dropColumn('period_key');
        });
    }
};

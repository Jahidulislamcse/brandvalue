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
        if (!Schema::hasColumn('referral_commissions', 'period_key')) {
            Schema::table('referral_commissions', function (Blueprint $table) {
                $table->string('period_key', 20)->default('onetime')->after('level');
            });
        }

        if (!Schema::hasColumn('referral_commissions', 'daily_profit_id')) {
            Schema::table('referral_commissions', function (Blueprint $table) {
                $table->foreignId('daily_profit_id')->nullable()->after('package_request_id')
                    ->constrained('daily_profits')->nullOnDelete();
            });
        }

        $indexNames = collect(Schema::getIndexes('referral_commissions'))
            ->pluck('name')
            ->all();

        // Add the NEW unique index FIRST so MySQL keeps a supporting index for the package_request_id FK
        if (!in_array('ref_comm_period_unique', $indexNames, true)) {
            Schema::table('referral_commissions', function (Blueprint $table) {
                $table->unique(
                    ['package_request_id', 'beneficiary_id', 'payout_type', 'level', 'period_key'],
                    'ref_comm_period_unique'
                );
            });
        }

        // Now safely drop the OLD unique index
        if (in_array('ref_comm_unique', $indexNames, true)) {
            Schema::table('referral_commissions', function (Blueprint $table) {
                $table->dropUnique('ref_comm_unique');
            });
        }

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
        $indexNames = collect(Schema::getIndexes('referral_commissions'))
            ->pluck('name')
            ->all();

        if (!in_array('ref_comm_unique', $indexNames, true)) {
            Schema::table('referral_commissions', function (Blueprint $table) {
                $table->unique(
                    ['package_request_id', 'beneficiary_id', 'payout_type', 'level'],
                    'ref_comm_unique'
                );
            });
        }

        if (in_array('ref_comm_period_unique', $indexNames, true)) {
            Schema::table('referral_commissions', function (Blueprint $table) {
                $table->dropUnique('ref_comm_period_unique');
            });
        }

        if (Schema::hasColumn('referral_commissions', 'daily_profit_id')) {
            Schema::table('referral_commissions', function (Blueprint $table) {
                $table->dropConstrainedForeignId('daily_profit_id');
            });
        }

        if (Schema::hasColumn('referral_commissions', 'period_key')) {
            Schema::table('referral_commissions', function (Blueprint $table) {
                $table->dropColumn('period_key');
            });
        }
    }
};

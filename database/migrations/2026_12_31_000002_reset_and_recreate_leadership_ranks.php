<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $now = now();

        // Remove all previous ranks and recreate the clean 7-rank hierarchy
        DB::table('leadership_ranks')->delete();

        DB::table('leadership_ranks')->insert([
            [
                'rank_code' => '১. MO',
                'rank_name' => 'Marketing Officer',
                'target_label' => '৫ লক্ষ মোট লক্ষ্য (২.৫L + ২.৫L)',
                'monthly_bonus' => 1500,
                'bonus_label' => '১,৫০০ টাকা',
                'incentive' => 'স্মার্টফোন',
                'is_active' => true,
                'sort_order' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'rank_code' => '২. MEx',
                'rank_name' => 'Marketing Executive',
                'target_label' => '১০ লক্ষ মোট লক্ষ্য (৫L + ৫L, min 5L single leg)',
                'monthly_bonus' => 3000,
                'bonus_label' => '৩,০০০ টাকা',
                'incentive' => 'কক্সবাজার ট্যুর',
                'is_active' => true,
                'sort_order' => 2,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'rank_code' => '৩. MM',
                'rank_name' => 'Marketing Manager',
                'target_label' => '২০ লক্ষ মোট লক্ষ্য (১০L + ১০L, min 10L single leg)',
                'monthly_bonus' => 6000,
                'bonus_label' => '৬,০০০ টাকা',
                'incentive' => 'ট্যুর ফান্ড',
                'is_active' => true,
                'sort_order' => 3,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'rank_code' => '৪. AGM',
                'rank_name' => 'Assistant General Manager',
                'target_label' => '৪০ লক্ষ মোট লক্ষ্য (২০L + ২০L)',
                'monthly_bonus' => 12000,
                'bonus_label' => '১২,০০০ টাকা',
                'incentive' => 'গাড়ি ফান্ড',
                'is_active' => true,
                'sort_order' => 4,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'rank_code' => '৫. DGD',
                'rank_name' => 'Deputy General Manager',
                'target_label' => '১ কোটি মোট লক্ষ্য (৫০L + ৫০L)',
                'monthly_bonus' => 25000,
                'bonus_label' => '২৫,০০০ টাকা',
                'incentive' => 'বাড়ি ফান্ড',
                'is_active' => true,
                'sort_order' => 5,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'rank_code' => '৬. GM',
                'rank_name' => 'General Manager',
                'target_label' => '২ কোটি মোট লক্ষ্য (১ কোটি + ১ কোটি)',
                'monthly_bonus' => 50000,
                'bonus_label' => '৫০,০০০ টাকা',
                'incentive' => '১% কোম্পানির প্রফিট শেয়ার',
                'is_active' => true,
                'sort_order' => 6,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'rank_code' => '৭. EDC',
                'rank_name' => 'Executive Director Club',
                'target_label' => '৫ কোটি মোট লক্ষ্য (২.৫ কোটি + ২.৫ কোটি)',
                'monthly_bonus' => 100000,
                'bonus_label' => '১,০০,০০০ টাকা (১ লক্ষ)',
                'incentive' => 'বিদেশ ভ্রমণ ফান্ড ও কোম্পানির ২% প্রফিট শেয়ার',
                'is_active' => true,
                'sort_order' => 7,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }

    public function down(): void
    {
        // Intentionally left non-destructive on rollback
    }
};

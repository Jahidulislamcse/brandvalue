<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $updates = [
            1 => ['rank_code' => '১. MO',  'rank_name' => 'Marketing Officer'],
            2 => ['rank_code' => '২. MEx', 'rank_name' => 'Marketing Executive'],
            3 => ['rank_code' => '৩. MM',  'rank_name' => 'Marketing Manager'],
            4 => ['rank_code' => '৪. AGM', 'rank_name' => 'Assistant General Manager'],
            5 => ['rank_code' => '৫. DGD', 'rank_name' => 'Deputy General Manager'],
            6 => ['rank_code' => '৬. GM',  'rank_name' => 'General Manager'],
            7 => ['rank_code' => '৭. EDC', 'rank_name' => 'Executive Director Club'],
        ];

        $ranks = DB::table('leadership_ranks')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        foreach ($ranks as $idx => $rank) {
            $pos = $idx + 1;
            if (isset($updates[$pos])) {
                DB::table('leadership_ranks')
                    ->where('id', $rank->id)
                    ->update([
                        'rank_code' => $updates[$pos]['rank_code'],
                        'rank_name' => $updates[$pos]['rank_name'],
                        'sort_order' => $pos,
                        'updated_at' => now(),
                    ]);
            }
        }

        // Update default hero slide subtitle referencing old rank range if still unchanged
        DB::table('hero_slides')
            ->where('subtitle', 'like', '%S.O থেকে E.D%')
            ->update([
                'subtitle' => DB::raw("REPLACE(subtitle, 'S.O থেকে E.D', 'MO থেকে EDC')"),
                'updated_at' => now(),
            ]);
    }

    public function down(): void
    {
        $old = [
            1 => ['rank_code' => '১. S.O',   'rank_name' => 'Sales Officer'],
            2 => ['rank_code' => '২. T.S.M', 'rank_name' => 'Team Sales Manager'],
            3 => ['rank_code' => '৩. S.M',   'rank_name' => 'Sales Manager'],
            4 => ['rank_code' => '৪. R.M',   'rank_name' => 'Regional Manager'],
            5 => ['rank_code' => '৫. N.S.M', 'rank_name' => 'National Sales Manager'],
            6 => ['rank_code' => '৬. G.M',   'rank_name' => 'General Manager'],
            7 => ['rank_code' => '৭. E.D',   'rank_name' => 'Executive Director'],
        ];

        $ranks = DB::table('leadership_ranks')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        foreach ($ranks as $idx => $rank) {
            $pos = $idx + 1;
            if (isset($old[$pos])) {
                DB::table('leadership_ranks')
                    ->where('id', $rank->id)
                    ->update([
                        'rank_code' => $old[$pos]['rank_code'],
                        'rank_name' => $old[$pos]['rank_name'],
                        'updated_at' => now(),
                    ]);
            }
        }

        DB::table('hero_slides')
            ->where('subtitle', 'like', '%MO থেকে EDC%')
            ->update([
                'subtitle' => DB::raw("REPLACE(subtitle, 'MO থেকে EDC', 'S.O থেকে E.D')"),
                'updated_at' => now(),
            ]);
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('referral_code', 24)->nullable()->unique()->after('phone');
            $table->foreignId('referred_by_id')->nullable()->after('referral_code')
                ->constrained('users')->nullOnDelete();
        });

        // Backfill existing users so the root admin and any existing members immediately have unique codes
        $users = DB::table('users')->orderBy('id')->get();
        $usedCodes = [];

        foreach ($users as $user) {
            if (!empty($user->referral_code)) {
                $usedCodes[strtoupper($user->referral_code)] = true;
                continue;
            }

            if ($user->is_admin && !isset($usedCodes['BV-ADMIN01'])) {
                $code = 'BV-ADMIN01';
            } else {
                do {
                    $code = 'BV-' . strtoupper(Str::random(6));
                } while (isset($usedCodes[$code]));
            }

            $usedCodes[$code] = true;
            DB::table('users')->where('id', $user->id)->update(['referral_code' => $code]);
        }
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('referred_by_id');
            $table->dropColumn('referral_code');
        });
    }
};

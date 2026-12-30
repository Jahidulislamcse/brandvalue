<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $exists = DB::table('site_settings')->where('key', 'admin_notification_phone')->exists();
        if (!$exists) {
            DB::table('site_settings')->insert([
                'key' => 'admin_notification_phone',
                'value' => null,
                'group' => 'sms',
                'label' => 'Notification SMS Number (Admin phone for new package request alerts)',
                'type' => 'text',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            Cache::forget('site_settings_map');
        }
    }

    public function down(): void
    {
        DB::table('site_settings')->where('key', 'admin_notification_phone')->delete();
        Cache::forget('site_settings_map');
    }
};

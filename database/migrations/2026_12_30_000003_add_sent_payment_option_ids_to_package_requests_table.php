<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('package_requests', function (Blueprint $table) {
            $table->json('sent_payment_option_ids')->nullable()->after('payment_instructions');
        });
    }

    public function down(): void
    {
        Schema::table('package_requests', function (Blueprint $table) {
            $table->dropColumn('sent_payment_option_ids');
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('package_requests', function (Blueprint $table) {
            $table->unsignedSmallInteger('duration_months')->default(6)->after('amount');
        });
    }

    public function down(): void
    {
        Schema::table('package_requests', function (Blueprint $table) {
            $table->dropColumn('duration_months');
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('marketing_payouts', function (Blueprint $table) {
            $table->id();
            $table->string('type'); // 'team' or 'referral'
            $table->string('level_label');
            $table->decimal('percentage', 6, 2)->default(0);
            $table->string('percentage_label');
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('marketing_payouts');
    }
};

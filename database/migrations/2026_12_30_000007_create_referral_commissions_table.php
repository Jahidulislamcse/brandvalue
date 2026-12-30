<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('referral_commissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('beneficiary_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('source_user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('package_request_id')->constrained('package_requests')->cascadeOnDelete();
            $table->string('payout_type', 20); // 'referral' or 'team'
            $table->unsignedTinyInteger('level'); // Generation / Layer (1..N)
            $table->decimal('percentage', 6, 2);
            $table->decimal('base_amount', 14, 2);
            $table->decimal('amount', 14, 2);
            $table->timestamps();

            $table->unique(
                ['package_request_id', 'beneficiary_id', 'payout_type', 'level'],
                'ref_comm_unique'
            );
            $table->index(['beneficiary_id', 'payout_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('referral_commissions');
    }
};

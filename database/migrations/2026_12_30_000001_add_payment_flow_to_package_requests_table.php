<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('package_requests', function (Blueprint $table) {
            $table->text('payment_instructions')->nullable()->after('admin_note');
            $table->string('payment_method', 60)->nullable()->after('payment_instructions');
            $table->string('member_payment_number', 60)->nullable()->after('payment_method');
            $table->string('member_transaction_id', 120)->nullable()->after('member_payment_number');
            $table->string('member_payment_proof_path')->nullable()->after('member_transaction_id');
            $table->string('receipt_number', 40)->nullable()->unique()->after('payment_receipt_original_name');
            $table->timestamp('payment_submitted_at')->nullable()->after('contacted_at');
        });
    }

    public function down(): void
    {
        Schema::table('package_requests', function (Blueprint $table) {
            $table->dropUnique(['receipt_number']);
            $table->dropColumn([
                'payment_instructions',
                'payment_method',
                'member_payment_number',
                'member_transaction_id',
                'member_payment_proof_path',
                'receipt_number',
                'payment_submitted_at',
            ]);
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('daily_profits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('package_request_id')->constrained()->cascadeOnDelete();
            $table->date('profit_date');
            $table->decimal('daily_rate', 8, 4)->default(0);
            $table->decimal('amount', 15, 2)->default(0);
            $table->timestamps();

            $table->unique(['package_request_id', 'profit_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('daily_profits');
    }
};

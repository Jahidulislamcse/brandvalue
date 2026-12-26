<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('leadership_ranks', function (Blueprint $table) {
            $table->id();
            $table->string('rank_code');
            $table->string('rank_name');
            $table->string('target_label');
            $table->decimal('monthly_bonus', 15, 2)->default(0);
            $table->string('bonus_label');
            $table->string('incentive');
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leadership_ranks');
    }
};

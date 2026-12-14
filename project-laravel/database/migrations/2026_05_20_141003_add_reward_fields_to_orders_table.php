<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->timestamp('stock_reduced_at')->nullable()->after('payment_status');

            $table->timestamp('reward_points_sent_at')->nullable()->after('stock_reduced_at');
            $table->string('reward_points_status')->nullable()->after('reward_points_sent_at');
            $table->text('reward_points_response')->nullable()->after('reward_points_status');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'stock_reduced_at',
                'reward_points_sent_at',
                'reward_points_status',
                'reward_points_response',
            ]);
        });
    }
};
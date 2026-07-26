<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('assigned_boxer_id')->nullable()->after('tracking_reference')->constrained('users')->nullOnDelete();
            $table->foreignId('assigned_delivery_id')->nullable()->after('assigned_boxer_id')->constrained('users')->nullOnDelete();
            $table->timestamp('estimated_delivery_at')->nullable()->after('assigned_delivery_id');
            $table->timestamp('packaged_at')->nullable()->after('estimated_delivery_at');
            $table->timestamp('delivered_at')->nullable()->after('packaged_at');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(['assigned_boxer_id']);
            $table->dropForeign(['assigned_delivery_id']);
            $table->dropColumn([
                'assigned_boxer_id',
                'assigned_delivery_id',
                'estimated_delivery_at',
                'packaged_at',
                'delivered_at',
            ]);
        });
    }
};

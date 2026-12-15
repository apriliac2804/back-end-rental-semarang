<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rentals', function (Blueprint $table) {
            $table->enum('delivery_method', ['pickup', 'delivery'])->default('pickup')->after('status');
            $table->string('pickup_time', 10)->nullable()->after('delivery_method');
            $table->text('delivery_address')->nullable()->after('pickup_time');
            $table->decimal('dp_amount', 14, 2)->default(0)->after('total_price');
            $table->enum('payment_status', ['unpaid', 'dp_paid', 'paid'])->default('unpaid')->after('dp_amount');
        });
    }

    public function down(): void
    {
        Schema::table('rentals', function (Blueprint $table) {
            $table->dropColumn(['delivery_method', 'pickup_time', 'delivery_address', 'dp_amount', 'payment_status']);
        });
    }
};

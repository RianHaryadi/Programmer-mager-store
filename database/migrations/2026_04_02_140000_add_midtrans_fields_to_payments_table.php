<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->string('midtrans_snap_token')->nullable()->after('duitku_payment_url');
            $table->string('midtrans_redirect_url', 500)->nullable()->after('midtrans_snap_token');
            $table->string('midtrans_transaction_id')->nullable()->after('midtrans_redirect_url');
            $table->string('midtrans_payment_type')->nullable()->after('midtrans_transaction_id');
            $table->string('payment_gateway')->default('midtrans')->after('payment_method');
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn([
                'midtrans_snap_token',
                'midtrans_redirect_url',
                'midtrans_transaction_id',
                'midtrans_payment_type',
                'payment_gateway',
            ]);
        });
    }
};

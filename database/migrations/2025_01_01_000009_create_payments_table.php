<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration 
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->string('payment_method')->default('manual_transfer');
            $table->string('bank_name')->nullable(); // BCA, BRI, etc.
            $table->string('account_name')->nullable();
            $table->string('account_number')->nullable();
            $table->decimal('amount', 12, 2);
            $table->string('proof_file')->nullable(); // uploaded transfer proof
            $table->enum('status', ['pending', 'confirmed', 'rejected'])->default('pending');
            $table->text('rejected_reason')->nullable();
            $table->timestamp('paid_at')->nullable(); // customer claimed to pay
            $table->timestamp('confirmed_at')->nullable(); // admin confirmed
            $table->foreignId('confirmed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};

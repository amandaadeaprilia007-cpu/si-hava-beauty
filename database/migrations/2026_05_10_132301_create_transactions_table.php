<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users');
            $table->string('invoice_number')->unique();

            // Shipping Info
            $table->enum('transaction_type', ['pickup', 'delivery'])->default('pickup');
            $table->decimal('shipping_cost', 15, 2)->default(0);
            $table->foreignId('address_id')->nullable()->constrained('addresses');

            // Financials
            $table->decimal('total_price', 15, 2);
            $table->decimal('tax', 15, 2)->default(0);
            $table->decimal('discount', 15, 2)->default(0);
            $table->decimal('final_price', 15, 2);

            // Payment
            $table->enum('payment_method', ['cash', 'qris', 'transfer', 'payment_gateway']);
            $table->string('payment_proof')->nullable();
            $table->timestamp('payment_at')->nullable();

            // Status
            $table->enum('status', [
                'pending',
                'approved',
                'processing',
                'shipping',
                'completed',
                'cancelled'
            ])->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};

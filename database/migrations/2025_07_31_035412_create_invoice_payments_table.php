<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
      public function up(): void {
        Schema::create('invoice_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invoice_id')->constrained()->onDelete('cascade');
            $table->decimal('amount_paid', 10, 2);
            $table->decimal('remaining_amount', 10, 2);
            $table->enum('payment_method', ['stripe', 'paypal', 'cash', 'manual']);
            $table->string('transaction_id')->nullable();
            $table->timestamp('payment_date');
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('invoice_payments');
    }
};

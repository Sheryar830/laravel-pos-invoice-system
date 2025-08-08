<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('sales', function (Blueprint $table) {
        $table->id();
        $table->foreignId('customer_id')->nullable()->constrained()->nullOnDelete();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->foreignId('warehouse_id')->nullable()->constrained()->nullOnDelete();
        $table->string('invoice_number')->unique();
        $table->dateTime('sale_date');
        $table->decimal('total', 10, 2)->default(0);
        $table->string('discount_type')->nullable(); // flat or percentage
        $table->decimal('discount_value', 10, 2)->nullable();
        $table->decimal('tax_amount', 10, 2)->nullable();
        $table->decimal('shipping_charge', 10, 2)->nullable();
        $table->decimal('grand_total', 10, 2)->default(0);
        $table->string('payment_status')->default('Pending');
        $table->string('payment_method')->nullable();
        $table->text('note')->nullable();
        $table->string('status')->default('Pending'); // Completed / Canceled etc.
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};

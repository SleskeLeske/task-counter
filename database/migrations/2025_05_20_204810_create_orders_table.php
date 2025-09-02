<?php

use Illuminate\Database\Migrations\Migration;
use App\Digisol\DigisolBlueprint;
use App\Facades\DigisolSchema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DigisolSchema::connection('sqlite')->create('orders', function (DigisolBlueprint $table) {
            $table->id();
            $table->string('order_number')->unique();
            $table->string('payment_method')->nullable();
            $table->string('payment_status')->default('pending');
            $table->string('currency')->default('NOK');
            $table->decimal('amount', 10, 2)->default(0);
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->foreignId('course_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('billing_name')->nullable();
            $table->string('billing_email')->nullable();
            $table->string('billing_address')->nullable();
            $table->string('billing_city')->nullable();
            $table->string('billing_zip')->nullable();
            $table->string('billing_country')->nullable();
            $table->string('shipping_name')->nullable();
            $table->string('shipping_email')->nullable();
            $table->string('shipping_address')->nullable();
            $table->string('shipping_city')->nullable();
            $table->string('shipping_zip')->nullable();
            $table->string('shipping_country')->nullable();
            $table->string('shipping_method')->nullable();
            $table->string('shipping_tracking_number')->nullable();
            $table->string('shipping_status')->default('pending');
            $table->string('shipping_carrier')->nullable();
            $table->string('shipping_cost')->default(0);
            $table->string('shipping_tax')->default(0);
            $table->string('shipping_discount')->default(0);
            $table->string('shipping_total')->default(0);
            $table->string('status')->default('pending');
            $table->string('notes')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DigisolSchema::connection('sqlite')->dropIfExists('orders');
    }
};

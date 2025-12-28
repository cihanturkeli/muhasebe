<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('contacts', function (Blueprint $table) {
            // Remove old address fields
            $table->dropColumn(['address', 'city', 'zip_code', 'state', 'country']);

            // Add customer group (only for customers)
            $table->foreignId('customer_group_id')->nullable()->after('type')->constrained()->nullOnDelete();

            // Invoice Address (Fatura Adresi)
            $table->text('billing_address')->nullable()->after('website');
            $table->string('billing_city')->nullable()->after('billing_address');
            $table->string('billing_zip_code')->nullable()->after('billing_city');
            $table->string('billing_state')->nullable()->after('billing_zip_code');
            $table->string('billing_country')->nullable()->after('billing_state');

            // Delivery Address (Teslimat Adresi) - optional
            $table->text('shipping_address')->nullable()->after('billing_country');
            $table->string('shipping_city')->nullable()->after('shipping_address');
            $table->string('shipping_zip_code')->nullable()->after('shipping_city');
            $table->string('shipping_state')->nullable()->after('shipping_zip_code');
            $table->string('shipping_country')->nullable()->after('shipping_state');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('contacts', function (Blueprint $table) {
            // Remove new address fields
            $table->dropForeign(['customer_group_id']);
            $table->dropColumn([
                'customer_group_id',
                'billing_address', 'billing_city', 'billing_zip_code', 'billing_state', 'billing_country',
                'shipping_address', 'shipping_city', 'shipping_zip_code', 'shipping_state', 'shipping_country'
            ]);

            // Add back old fields
            $table->text('address')->nullable();
            $table->string('city')->nullable();
            $table->string('zip_code')->nullable();
            $table->string('state')->nullable();
            $table->string('country')->nullable();
        });
    }
};

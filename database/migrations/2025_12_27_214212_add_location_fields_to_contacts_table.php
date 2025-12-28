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
            // Add foreign keys for country, state, and city
            $table->foreignId('billing_country_id')->nullable()->after('billing_country')->constrained('countries')->onDelete('set null');
            $table->foreignId('billing_state_id')->nullable()->after('billing_state')->constrained('states')->onDelete('set null');
            $table->foreignId('billing_city_id')->nullable()->after('billing_city')->constrained('cities')->onDelete('set null');

            $table->foreignId('shipping_country_id')->nullable()->after('shipping_country')->constrained('countries')->onDelete('set null');
            $table->foreignId('shipping_state_id')->nullable()->after('shipping_state')->constrained('states')->onDelete('set null');
            $table->foreignId('shipping_city_id')->nullable()->after('shipping_city')->constrained('cities')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('contacts', function (Blueprint $table) {
            $table->dropForeign(['billing_country_id']);
            $table->dropForeign(['billing_state_id']);
            $table->dropForeign(['billing_city_id']);
            $table->dropForeign(['shipping_country_id']);
            $table->dropForeign(['shipping_state_id']);
            $table->dropForeign(['shipping_city_id']);

            $table->dropColumn(['billing_country_id', 'billing_state_id', 'billing_city_id']);
            $table->dropColumn(['shipping_country_id', 'shipping_state_id', 'shipping_city_id']);
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->string('type'); // product, service
            $table->string('name');
            $table->string('sku')->nullable(); // Stock Keeping Unit
            $table->text('description')->nullable();

            // Pricing - 3 different prices for customer groups
            $table->decimal('sale_price', 15, 4)->default(0); // Verkaufpreise
            $table->decimal('ebay_price', 15, 4)->default(0); // Ebay Preise
            $table->decimal('amazon_price', 15, 4)->default(0); // Amazon Preise
            $table->decimal('purchase_price', 15, 4)->default(0); // Einkaufspreis

            // Inventory
            $table->integer('quantity')->default(0);

            // Relations
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('tax_id')->nullable()->constrained()->nullOnDelete();

            // Picture
            $table->string('picture')->nullable();

            $table->boolean('enabled')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->index('company_id');
            $table->index('type');
            $table->index('sku');
        });
    }

    public function down()
    {
        Schema::dropIfExists('items');
    }
};

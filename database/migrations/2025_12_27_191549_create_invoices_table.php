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
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->foreignId('contact_id')->constrained()->cascadeOnDelete(); // Customer
            $table->foreignId('currency_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();

            // Invoice details
            $table->string('invoice_number')->unique();
            $table->date('invoiced_at');
            $table->date('due_at');

            // Status: draft, sent, viewed, partial, paid, cancelled
            $table->string('status')->default('draft');

            // Amounts
            $table->decimal('amount', 15, 4)->default(0); // Subtotal before tax
            $table->decimal('tax_amount', 15, 4)->default(0);
            $table->decimal('discount_amount', 15, 4)->default(0);
            $table->decimal('total', 15, 4)->default(0); // Final total

            // Notes
            $table->text('notes')->nullable();
            $table->text('footer')->nullable();

            $table->boolean('enabled')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->index('company_id');
            $table->index('contact_id');
            $table->index('status');
            $table->index('invoiced_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};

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
        Schema::create('currencies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->string('name'); // e.g., Turkish Lira
            $table->string('code', 3); // e.g., TRY, USD, EUR
            $table->decimal('rate', 15, 8)->default(1.00000000);
            $table->string('precision')->default('2');
            $table->string('symbol')->default('₺');
            $table->boolean('symbol_first')->default(true);
            $table->string('decimal_mark')->default(',');
            $table->string('thousands_separator')->default('.');
            $table->boolean('enabled')->default(false);
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['company_id', 'code', 'deleted_at']);
            $table->index('company_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('currencies');
    }
};

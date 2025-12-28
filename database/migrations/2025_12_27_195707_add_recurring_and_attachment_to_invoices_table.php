<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            // Recurring invoice fields
            $table->string('recurring_type')->nullable()->after('status'); // Nein, Täglich, Wöchentlich, Monatlich, Jährlich, Benutzerdefiniert
            $table->integer('recurring_interval')->nullable()->after('recurring_type'); // Jeden X
            $table->string('recurring_period')->nullable()->after('recurring_interval'); // Tag(e), Woche(n), Monat(e), Jahr(e)
            $table->integer('recurring_count')->nullable()->after('recurring_period'); // mal - how many times to repeat
            $table->date('recurring_next_date')->nullable()->after('recurring_count'); // Next invoice date

            // Attachment
            $table->string('attachment')->nullable()->after('footer'); // File path for PDF/image
        });
    }

    public function down(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->dropColumn([
                'recurring_type',
                'recurring_interval',
                'recurring_period',
                'recurring_count',
                'recurring_next_date',
                'attachment'
            ]);
        });
    }
};

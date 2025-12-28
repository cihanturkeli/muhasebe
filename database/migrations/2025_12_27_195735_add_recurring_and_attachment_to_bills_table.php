<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bills', function (Blueprint $table) {
            // Recurring bill fields
            $table->string('recurring_type')->nullable()->after('status');
            $table->integer('recurring_interval')->nullable()->after('recurring_type');
            $table->string('recurring_period')->nullable()->after('recurring_interval');
            $table->integer('recurring_count')->nullable()->after('recurring_period');
            $table->date('recurring_next_date')->nullable()->after('recurring_count');

            // Attachment
            $table->string('attachment')->nullable()->after('footer');
        });
    }

    public function down(): void
    {
        Schema::table('bills', function (Blueprint $table) {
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

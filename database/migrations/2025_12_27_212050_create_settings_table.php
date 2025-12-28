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
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->onDelete('cascade');

            // Firma tab
            $table->string('company_name')->nullable();
            $table->string('company_email')->nullable();
            $table->string('company_tax_number')->nullable();
            $table->string('company_phone')->nullable();
            $table->text('company_address')->nullable();
            $table->string('company_logo')->nullable();

            // Lokalisation tab
            $table->string('financial_year_start')->default('01-01');
            $table->string('timezone')->default('Europe/Berlin');
            $table->string('date_format')->default('d.m.Y');
            $table->string('date_separator')->default('.');
            $table->string('percent_position')->default('after');

            // Rechnung tab
            $table->string('invoice_prefix')->default('INV-');
            $table->integer('invoice_number_next')->default(1);
            $table->integer('invoice_number_digit')->default(5);
            $table->string('price_label')->default('Preis');
            $table->string('quantity_label')->default('Menge');
            $table->string('item_name_label')->default('Artikel');
            $table->string('invoice_logo')->nullable();

            // Standardeinstellungen tab
            $table->string('default_account')->nullable();
            $table->string('default_currency')->default('EUR');
            $table->string('default_tax_rate')->nullable();
            $table->string('default_payment_method')->default('cash');
            $table->string('default_language')->default('de');

            // E-Mail tab
            $table->string('email_protocol')->default('smtp');
            $table->string('smtp_host')->nullable();
            $table->integer('smtp_port')->default(587);
            $table->string('smtp_username')->nullable();
            $table->string('smtp_password')->nullable();
            $table->string('smtp_encryption')->default('tls');
            $table->string('sendmail_path')->default('/usr/sbin/sendmail -bs');

            // Zeitpläne tab
            $table->boolean('schedule_invoice_reminder')->default(false);
            $table->integer('schedule_invoice_reminder_days')->nullable();
            $table->integer('schedule_invoice_reminder_before_days')->nullable();
            $table->boolean('schedule_bill_reminder')->default(false);
            $table->integer('schedule_bill_reminder_days')->nullable();
            $table->integer('schedule_bill_reminder_before_days')->nullable();
            $table->boolean('schedule_item_reminder')->default(false);
            $table->integer('schedule_item_stock_days')->nullable();
            $table->string('cron_command')->nullable();
            $table->time('schedule_time')->nullable();

            // Darstellung tab
            $table->string('theme')->default('light');
            $table->integer('items_per_page')->default(25);
            $table->boolean('use_gravatar')->default(true);

            // System tab
            $table->string('session_driver')->default('file');
            $table->integer('session_lifetime')->default(120);
            $table->integer('max_file_size')->default(5);
            $table->string('allowed_file_types')->default('pdf,png,jpg,jpeg');

            $table->timestamps();

            // Each company should have only one settings record
            $table->unique('company_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};

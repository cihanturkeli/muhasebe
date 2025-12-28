<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'company_id',
        // Firma
        'company_name',
        'company_email',
        'company_tax_number',
        'company_phone',
        'company_address',
        'company_logo',
        // Lokalisation
        'financial_year_start',
        'timezone',
        'date_format',
        'date_separator',
        'percent_position',
        // Rechnung
        'invoice_prefix',
        'invoice_number_next',
        'invoice_number_digit',
        'price_label',
        'quantity_label',
        'item_name_label',
        'invoice_logo',
        // Standardeinstellungen
        'default_account',
        'default_currency',
        'default_tax_rate',
        'default_payment_method',
        'default_language',
        // E-Mail
        'email_protocol',
        'smtp_host',
        'smtp_port',
        'smtp_username',
        'smtp_password',
        'smtp_encryption',
        'sendmail_path',
        // Zeitpläne
        'schedule_invoice_reminder',
        'schedule_invoice_reminder_days',
        'schedule_invoice_reminder_before_days',
        'schedule_bill_reminder',
        'schedule_bill_reminder_days',
        'schedule_bill_reminder_before_days',
        'schedule_item_reminder',
        'schedule_item_stock_days',
        'cron_command',
        'schedule_time',
        // Darstellung
        'theme',
        'items_per_page',
        'use_gravatar',
        // System
        'session_driver',
        'session_lifetime',
        'max_file_size',
        'allowed_file_types',
    ];

    protected $casts = [
        'schedule_invoice_reminder' => 'boolean',
        'schedule_bill_reminder' => 'boolean',
        'schedule_item_reminder' => 'boolean',
        'use_gravatar' => 'boolean',
        'smtp_port' => 'integer',
        'invoice_number_next' => 'integer',
        'invoice_number_digit' => 'integer',
        'items_per_page' => 'integer',
        'session_lifetime' => 'integer',
        'max_file_size' => 'integer',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }
}

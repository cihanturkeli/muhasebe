<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Models\Currency;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingsController extends Controller
{
    /**
     * Display the settings page with tabs
     */
    public function index()
    {
        // Get or create settings record
        $settings = Setting::first();

        if (!$settings) {
            $settings = Setting::create([
                'company_name' => config('app.name', 'Laravel'),
                'timezone' => config('app.timezone', 'UTC'),
                'date_format' => 'd-m-Y',
                'date_separator' => '-',
                'percent_position' => 'after',
                'invoice_prefix' => 'INV-',
                'invoice_number_next' => 1,
                'invoice_number_digit' => 5,
                'price_label' => 'Preis',
                'quantity_label' => 'Menge',
                'item_name_label' => 'Artikelname',
                'default_currency' => 'EUR',
                'default_language' => 'de',
                'email_protocol' => 'smtp',
                'smtp_port' => 587,
                'smtp_encryption' => 'tls',
                'schedule_invoice_reminder' => false,
                'schedule_invoice_reminder_days' => 7,
                'schedule_invoice_reminder_before_days' => 3,
                'schedule_bill_reminder' => false,
                'schedule_bill_reminder_days' => 7,
                'schedule_bill_reminder_before_days' => 3,
                'schedule_item_reminder' => false,
                'schedule_item_stock_days' => 7,
                'theme' => 'light',
                'items_per_page' => 25,
                'use_gravatar' => true,
                'session_driver' => 'file',
                'session_lifetime' => 120,
                'max_file_size' => 10240,
                'allowed_file_types' => 'jpg,jpeg,png,gif,pdf,doc,docx,xls,xlsx',
            ]);
        }

        // Get currencies for dropdown
        $currencies = Currency::where('enabled', true)->get();

        // Get categories for default account dropdown
        $categories = Category::where('enabled', true)->get();

        // Get available timezones
        $timezones = timezone_identifiers_list();

        return view('settings.index', compact('settings', 'currencies', 'categories', 'timezones'));
    }

    /**
     * Update all settings
     */
    public function update(Request $request)
    {
        $settings = Setting::first();

        if (!$settings) {
            $settings = new Setting();
        }

        // Validate the request
        $validated = $request->validate([
            // Firma
            'company_name' => 'nullable|string|max:255',
            'company_email' => 'nullable|email|max:255',
            'company_tax_number' => 'nullable|string|max:255',
            'company_phone' => 'nullable|string|max:255',
            'company_address' => 'nullable|string',
            'company_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',

            // Lokalisation
            'financial_year_start' => 'nullable|string|max:5',
            'timezone' => 'nullable|string|max:255',
            'date_format' => 'nullable|string|max:50',
            'date_separator' => 'nullable|string|max:1',
            'percent_position' => 'nullable|in:before,after',

            // Rechnung
            'invoice_prefix' => 'nullable|string|max:50',
            'invoice_number_next' => 'nullable|integer|min:1',
            'invoice_number_digit' => 'nullable|integer|min:1|max:10',
            'price_label' => 'nullable|string|max:255',
            'quantity_label' => 'nullable|string|max:255',
            'item_name_label' => 'nullable|string|max:255',
            'invoice_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',

            // Standardeinstellungen
            'default_account' => 'nullable|string|max:255',
            'default_currency' => 'nullable|string|max:10',
            'default_tax_rate' => 'nullable|numeric|min:0|max:100',
            'default_payment_method' => 'nullable|string|max:255',
            'default_language' => 'nullable|string|max:10',

            // E-Mail
            'email_protocol' => 'nullable|in:smtp,sendmail,mail',
            'smtp_host' => 'nullable|string|max:255',
            'smtp_port' => 'nullable|integer|min:1|max:65535',
            'smtp_username' => 'nullable|string|max:255',
            'smtp_password' => 'nullable|string|max:255',
            'smtp_encryption' => 'nullable|in:tls,ssl,none',
            'sendmail_path' => 'nullable|string|max:255',

            // Zeitpläne
            'schedule_invoice_reminder' => 'nullable|boolean',
            'schedule_invoice_reminder_days' => 'nullable|integer|min:1',
            'schedule_invoice_reminder_before_days' => 'nullable|integer|min:1',
            'schedule_bill_reminder' => 'nullable|boolean',
            'schedule_bill_reminder_days' => 'nullable|integer|min:1',
            'schedule_bill_reminder_before_days' => 'nullable|integer|min:1',
            'schedule_item_reminder' => 'nullable|boolean',
            'schedule_item_stock_days' => 'nullable|integer|min:1',
            'cron_command' => 'nullable|string',
            'schedule_time' => 'nullable|string|max:5',

            // Darstellung
            'theme' => 'nullable|in:light,dark',
            'items_per_page' => 'nullable|integer|min:10|max:100',
            'use_gravatar' => 'nullable|boolean',

            // System
            'session_driver' => 'nullable|in:file,cookie,database,memcached,redis',
            'session_lifetime' => 'nullable|integer|min:1',
            'max_file_size' => 'nullable|integer|min:1',
            'allowed_file_types' => 'nullable|string',
        ]);

        // Handle company logo upload
        if ($request->hasFile('company_logo')) {
            // Delete old logo if exists
            if ($settings->company_logo) {
                Storage::disk('public')->delete($settings->company_logo);
            }

            $path = $request->file('company_logo')->store('logos', 'public');
            $validated['company_logo'] = $path;
        }

        // Handle invoice logo upload
        if ($request->hasFile('invoice_logo')) {
            // Delete old logo if exists
            if ($settings->invoice_logo) {
                Storage::disk('public')->delete($settings->invoice_logo);
            }

            $path = $request->file('invoice_logo')->store('logos', 'public');
            $validated['invoice_logo'] = $path;
        }

        // Convert checkbox values to boolean
        $validated['schedule_invoice_reminder'] = $request->has('schedule_invoice_reminder');
        $validated['schedule_bill_reminder'] = $request->has('schedule_bill_reminder');
        $validated['schedule_item_reminder'] = $request->has('schedule_item_reminder');
        $validated['use_gravatar'] = $request->has('use_gravatar');

        // Update settings
        $settings->fill($validated);
        $settings->save();

        return redirect()->route('settings.index')
            ->with('success', 'Einstellungen wurden erfolgreich aktualisiert.');
    }
}

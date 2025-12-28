@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h2>Einstellungen</h2>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Es gab Fehler bei der Validierung:</strong>
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <!-- Tab Navigation -->
            <ul class="nav nav-tabs mb-4" id="settingsTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="firma-tab" data-bs-toggle="tab" data-bs-target="#firma" type="button" role="tab">
                        <i class="bi bi-building"></i> Firma
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="lokalisation-tab" data-bs-toggle="tab" data-bs-target="#lokalisation" type="button" role="tab">
                        <i class="bi bi-globe"></i> Lokalisation
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="rechnung-tab" data-bs-toggle="tab" data-bs-target="#rechnung" type="button" role="tab">
                        <i class="bi bi-receipt"></i> Rechnung
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="standard-tab" data-bs-toggle="tab" data-bs-target="#standard" type="button" role="tab">
                        <i class="bi bi-sliders"></i> Standardeinstellungen
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="email-tab" data-bs-toggle="tab" data-bs-target="#email" type="button" role="tab">
                        <i class="bi bi-envelope"></i> E-Mail
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="zeitplane-tab" data-bs-toggle="tab" data-bs-target="#zeitplane" type="button" role="tab">
                        <i class="bi bi-clock"></i> Zeitpläne
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="darstellung-tab" data-bs-toggle="tab" data-bs-target="#darstellung" type="button" role="tab">
                        <i class="bi bi-palette"></i> Darstellung
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="system-tab" data-bs-toggle="tab" data-bs-target="#system" type="button" role="tab">
                        <i class="bi bi-gear"></i> System
                    </button>
                </li>
            </ul>

            <!-- Form -->
            <form action="{{ route('settings.update') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <!-- Tab Content -->
                <div class="tab-content" id="settingsTabContent">

                    <!-- Firma Tab -->
                    <div class="tab-pane fade show active" id="firma" role="tabpanel">
                        <h4 class="mb-4">Firma</h4>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="company_name" class="form-label">Firmenname</label>
                                <input type="text" class="form-control @error('company_name') is-invalid @enderror"
                                       id="company_name" name="company_name"
                                       value="{{ old('company_name', $settings->company_name) }}">
                                @error('company_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="company_email" class="form-label">Firmen-E-Mail</label>
                                <input type="email" class="form-control @error('company_email') is-invalid @enderror"
                                       id="company_email" name="company_email"
                                       value="{{ old('company_email', $settings->company_email) }}">
                                @error('company_email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="company_tax_number" class="form-label">Steuernummer</label>
                                <input type="text" class="form-control @error('company_tax_number') is-invalid @enderror"
                                       id="company_tax_number" name="company_tax_number"
                                       value="{{ old('company_tax_number', $settings->company_tax_number) }}">
                                @error('company_tax_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="company_phone" class="form-label">Telefon</label>
                                <input type="text" class="form-control @error('company_phone') is-invalid @enderror"
                                       id="company_phone" name="company_phone"
                                       value="{{ old('company_phone', $settings->company_phone) }}">
                                @error('company_phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="company_address" class="form-label">Adresse</label>
                            <textarea class="form-control @error('company_address') is-invalid @enderror"
                                      id="company_address" name="company_address" rows="3">{{ old('company_address', $settings->company_address) }}</textarea>
                            @error('company_address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="company_logo" class="form-label">Firmenlogo</label>
                            @if($settings->company_logo)
                                <div class="mb-2">
                                    <img src="{{ Storage::url($settings->company_logo) }}" alt="Company Logo" style="max-height: 100px;">
                                </div>
                            @endif
                            <input type="file" class="form-control @error('company_logo') is-invalid @enderror"
                                   id="company_logo" name="company_logo" accept="image/*">
                            <div class="form-text">Erlaubte Formate: JPG, PNG, GIF. Max. Größe: 2MB</div>
                            @error('company_logo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Lokalisation Tab -->
                    <div class="tab-pane fade" id="lokalisation" role="tabpanel">
                        <h4 class="mb-4">Lokalisation</h4>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="financial_year_start" class="form-label">Geschäftsjahrbeginn</label>
                                <input type="text" class="form-control @error('financial_year_start') is-invalid @enderror"
                                       id="financial_year_start" name="financial_year_start"
                                       value="{{ old('financial_year_start', $settings->financial_year_start) }}"
                                       placeholder="01-01">
                                <div class="form-text">Format: MM-DD (z.B. 01-01 für 1. Januar)</div>
                                @error('financial_year_start')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="timezone" class="form-label">Zeitzone</label>
                                <select class="form-select @error('timezone') is-invalid @enderror"
                                        id="timezone" name="timezone">
                                    <option value="">Bitte wählen</option>
                                    @foreach($timezones as $timezone)
                                        <option value="{{ $timezone }}"
                                                {{ old('timezone', $settings->timezone) == $timezone ? 'selected' : '' }}>
                                            {{ $timezone }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('timezone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="date_format" class="form-label">Datumsformat</label>
                                <select class="form-select @error('date_format') is-invalid @enderror"
                                        id="date_format" name="date_format">
                                    <option value="d-m-Y" {{ old('date_format', $settings->date_format) == 'd-m-Y' ? 'selected' : '' }}>Tag-Monat-Jahr (31-12-2023)</option>
                                    <option value="m-d-Y" {{ old('date_format', $settings->date_format) == 'm-d-Y' ? 'selected' : '' }}>Monat-Tag-Jahr (12-31-2023)</option>
                                    <option value="Y-m-d" {{ old('date_format', $settings->date_format) == 'Y-m-d' ? 'selected' : '' }}>Jahr-Monat-Tag (2023-12-31)</option>
                                </select>
                                @error('date_format')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="date_separator" class="form-label">Datumstrenner</label>
                                <select class="form-select @error('date_separator') is-invalid @enderror"
                                        id="date_separator" name="date_separator">
                                    <option value="-" {{ old('date_separator', $settings->date_separator) == '-' ? 'selected' : '' }}>Bindestrich (-)</option>
                                    <option value="/" {{ old('date_separator', $settings->date_separator) == '/' ? 'selected' : '' }}>Schrägstrich (/)</option>
                                    <option value="." {{ old('date_separator', $settings->date_separator) == '.' ? 'selected' : '' }}>Punkt (.)</option>
                                </select>
                                @error('date_separator')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="percent_position" class="form-label">Prozentzeichen Position</label>
                                <select class="form-select @error('percent_position') is-invalid @enderror"
                                        id="percent_position" name="percent_position">
                                    <option value="after" {{ old('percent_position', $settings->percent_position) == 'after' ? 'selected' : '' }}>Nach der Zahl (20%)</option>
                                    <option value="before" {{ old('percent_position', $settings->percent_position) == 'before' ? 'selected' : '' }}>Vor der Zahl (%20)</option>
                                </select>
                                @error('percent_position')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Rechnung Tab -->
                    <div class="tab-pane fade" id="rechnung" role="tabpanel">
                        <h4 class="mb-4">Rechnung</h4>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="invoice_prefix" class="form-label">Rechnungspräfix</label>
                                <input type="text" class="form-control @error('invoice_prefix') is-invalid @enderror"
                                       id="invoice_prefix" name="invoice_prefix"
                                       value="{{ old('invoice_prefix', $settings->invoice_prefix) }}"
                                       placeholder="INV-">
                                @error('invoice_prefix')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="invoice_number_next" class="form-label">Nächste Rechnungsnummer</label>
                                <input type="number" class="form-control @error('invoice_number_next') is-invalid @enderror"
                                       id="invoice_number_next" name="invoice_number_next"
                                       value="{{ old('invoice_number_next', $settings->invoice_number_next) }}"
                                       min="1">
                                @error('invoice_number_next')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="invoice_number_digit" class="form-label">Rechnungsnummer Stellen</label>
                                <input type="number" class="form-control @error('invoice_number_digit') is-invalid @enderror"
                                       id="invoice_number_digit" name="invoice_number_digit"
                                       value="{{ old('invoice_number_digit', $settings->invoice_number_digit) }}"
                                       min="1" max="10">
                                <div class="form-text">Anzahl der Ziffern (z.B. 5 für 00001)</div>
                                @error('invoice_number_digit')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="price_label" class="form-label">Preisbezeichnung</label>
                                <input type="text" class="form-control @error('price_label') is-invalid @enderror"
                                       id="price_label" name="price_label"
                                       value="{{ old('price_label', $settings->price_label) }}">
                                @error('price_label')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="quantity_label" class="form-label">Mengenbezeichnung</label>
                                <input type="text" class="form-control @error('quantity_label') is-invalid @enderror"
                                       id="quantity_label" name="quantity_label"
                                       value="{{ old('quantity_label', $settings->quantity_label) }}">
                                @error('quantity_label')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="item_name_label" class="form-label">Artikelbezeichnung</label>
                                <input type="text" class="form-control @error('item_name_label') is-invalid @enderror"
                                       id="item_name_label" name="item_name_label"
                                       value="{{ old('item_name_label', $settings->item_name_label) }}">
                                @error('item_name_label')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="invoice_logo" class="form-label">Rechnungslogo</label>
                            @if($settings->invoice_logo)
                                <div class="mb-2">
                                    <img src="{{ Storage::url($settings->invoice_logo) }}" alt="Invoice Logo" style="max-height: 100px;">
                                </div>
                            @endif
                            <input type="file" class="form-control @error('invoice_logo') is-invalid @enderror"
                                   id="invoice_logo" name="invoice_logo" accept="image/*">
                            <div class="form-text">Erlaubte Formate: JPG, PNG, GIF. Max. Größe: 2MB</div>
                            @error('invoice_logo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Standardeinstellungen Tab -->
                    <div class="tab-pane fade" id="standard" role="tabpanel">
                        <h4 class="mb-4">Standardeinstellungen</h4>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="default_account" class="form-label">Standardkonto</label>
                                <select class="form-select @error('default_account') is-invalid @enderror"
                                        id="default_account" name="default_account">
                                    <option value="">Bitte wählen</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}"
                                                {{ old('default_account', $settings->default_account) == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('default_account')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="default_currency" class="form-label">Standardwährung</label>
                                <select class="form-select @error('default_currency') is-invalid @enderror"
                                        id="default_currency" name="default_currency">
                                    <option value="">Bitte wählen</option>
                                    @foreach($currencies as $currency)
                                        <option value="{{ $currency->code }}"
                                                {{ old('default_currency', $settings->default_currency) == $currency->code ? 'selected' : '' }}>
                                            {{ $currency->name }} ({{ $currency->code }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('default_currency')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="default_tax_rate" class="form-label">Standard Steuersatz (%)</label>
                                <input type="number" class="form-control @error('default_tax_rate') is-invalid @enderror"
                                       id="default_tax_rate" name="default_tax_rate"
                                       value="{{ old('default_tax_rate', $settings->default_tax_rate) }}"
                                       min="0" max="100" step="0.01">
                                @error('default_tax_rate')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="default_payment_method" class="form-label">Standard Zahlungsmethode</label>
                                <select class="form-select @error('default_payment_method') is-invalid @enderror"
                                        id="default_payment_method" name="default_payment_method">
                                    <option value="">Bitte wählen</option>
                                    <option value="cash" {{ old('default_payment_method', $settings->default_payment_method) == 'cash' ? 'selected' : '' }}>Bargeld</option>
                                    <option value="bank_transfer" {{ old('default_payment_method', $settings->default_payment_method) == 'bank_transfer' ? 'selected' : '' }}>Banküberweisung</option>
                                    <option value="credit_card" {{ old('default_payment_method', $settings->default_payment_method) == 'credit_card' ? 'selected' : '' }}>Kreditkarte</option>
                                    <option value="paypal" {{ old('default_payment_method', $settings->default_payment_method) == 'paypal' ? 'selected' : '' }}>PayPal</option>
                                </select>
                                @error('default_payment_method')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="default_language" class="form-label">Standardsprache</label>
                                <select class="form-select @error('default_language') is-invalid @enderror"
                                        id="default_language" name="default_language">
                                    <option value="de" {{ old('default_language', $settings->default_language) == 'de' ? 'selected' : '' }}>Deutsch</option>
                                    <option value="en" {{ old('default_language', $settings->default_language) == 'en' ? 'selected' : '' }}>English</option>
                                    <option value="tr" {{ old('default_language', $settings->default_language) == 'tr' ? 'selected' : '' }}>Türkçe</option>
                                </select>
                                @error('default_language')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- E-Mail Tab -->
                    <div class="tab-pane fade" id="email" role="tabpanel">
                        <h4 class="mb-4">E-Mail</h4>

                        <div class="mb-3">
                            <label for="email_protocol" class="form-label">E-Mail-Protokoll</label>
                            <select class="form-select @error('email_protocol') is-invalid @enderror"
                                    id="email_protocol" name="email_protocol">
                                <option value="smtp" {{ old('email_protocol', $settings->email_protocol) == 'smtp' ? 'selected' : '' }}>SMTP</option>
                                <option value="sendmail" {{ old('email_protocol', $settings->email_protocol) == 'sendmail' ? 'selected' : '' }}>Sendmail</option>
                                <option value="mail" {{ old('email_protocol', $settings->email_protocol) == 'mail' ? 'selected' : '' }}>PHP Mail</option>
                            </select>
                            @error('email_protocol')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div id="smtp-settings">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="smtp_host" class="form-label">SMTP Host</label>
                                    <input type="text" class="form-control @error('smtp_host') is-invalid @enderror"
                                           id="smtp_host" name="smtp_host"
                                           value="{{ old('smtp_host', $settings->smtp_host) }}"
                                           placeholder="smtp.example.com">
                                    @error('smtp_host')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="smtp_port" class="form-label">SMTP Port</label>
                                    <input type="number" class="form-control @error('smtp_port') is-invalid @enderror"
                                           id="smtp_port" name="smtp_port"
                                           value="{{ old('smtp_port', $settings->smtp_port) }}"
                                           placeholder="587">
                                    @error('smtp_port')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="smtp_username" class="form-label">SMTP Benutzername</label>
                                    <input type="text" class="form-control @error('smtp_username') is-invalid @enderror"
                                           id="smtp_username" name="smtp_username"
                                           value="{{ old('smtp_username', $settings->smtp_username) }}">
                                    @error('smtp_username')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="smtp_password" class="form-label">SMTP Passwort</label>
                                    <input type="password" class="form-control @error('smtp_password') is-invalid @enderror"
                                           id="smtp_password" name="smtp_password"
                                           value="{{ old('smtp_password', $settings->smtp_password) }}"
                                           placeholder="Leer lassen, um aktuelles Passwort beizubehalten">
                                    @error('smtp_password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="smtp_encryption" class="form-label">SMTP Verschlüsselung</label>
                                <select class="form-select @error('smtp_encryption') is-invalid @enderror"
                                        id="smtp_encryption" name="smtp_encryption">
                                    <option value="tls" {{ old('smtp_encryption', $settings->smtp_encryption) == 'tls' ? 'selected' : '' }}>TLS</option>
                                    <option value="ssl" {{ old('smtp_encryption', $settings->smtp_encryption) == 'ssl' ? 'selected' : '' }}>SSL</option>
                                    <option value="none" {{ old('smtp_encryption', $settings->smtp_encryption) == 'none' ? 'selected' : '' }}>Keine</option>
                                </select>
                                @error('smtp_encryption')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div id="sendmail-settings" style="display: none;">
                            <div class="mb-3">
                                <label for="sendmail_path" class="form-label">Sendmail Pfad</label>
                                <input type="text" class="form-control @error('sendmail_path') is-invalid @enderror"
                                       id="sendmail_path" name="sendmail_path"
                                       value="{{ old('sendmail_path', $settings->sendmail_path) }}"
                                       placeholder="/usr/sbin/sendmail">
                                @error('sendmail_path')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Zeitpläne Tab -->
                    <div class="tab-pane fade" id="zeitplane" role="tabpanel">
                        <h4 class="mb-4">Zeitpläne</h4>

                        <div class="card mb-3">
                            <div class="card-header">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox"
                                           id="schedule_invoice_reminder" name="schedule_invoice_reminder"
                                           value="1" {{ old('schedule_invoice_reminder', $settings->schedule_invoice_reminder) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="schedule_invoice_reminder">
                                        Rechnungserinnerung aktivieren
                                    </label>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="schedule_invoice_reminder_days" class="form-label">Erinnerung nach (Tage)</label>
                                        <input type="number" class="form-control @error('schedule_invoice_reminder_days') is-invalid @enderror"
                                               id="schedule_invoice_reminder_days" name="schedule_invoice_reminder_days"
                                               value="{{ old('schedule_invoice_reminder_days', $settings->schedule_invoice_reminder_days) }}"
                                               min="1">
                                        @error('schedule_invoice_reminder_days')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="schedule_invoice_reminder_before_days" class="form-label">Erinnerung vor Fälligkeit (Tage)</label>
                                        <input type="number" class="form-control @error('schedule_invoice_reminder_before_days') is-invalid @enderror"
                                               id="schedule_invoice_reminder_before_days" name="schedule_invoice_reminder_before_days"
                                               value="{{ old('schedule_invoice_reminder_before_days', $settings->schedule_invoice_reminder_before_days) }}"
                                               min="1">
                                        @error('schedule_invoice_reminder_before_days')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card mb-3">
                            <div class="card-header">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox"
                                           id="schedule_bill_reminder" name="schedule_bill_reminder"
                                           value="1" {{ old('schedule_bill_reminder', $settings->schedule_bill_reminder) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="schedule_bill_reminder">
                                        Rechnungserinnerung für Ausgaben aktivieren
                                    </label>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="schedule_bill_reminder_days" class="form-label">Erinnerung nach (Tage)</label>
                                        <input type="number" class="form-control @error('schedule_bill_reminder_days') is-invalid @enderror"
                                               id="schedule_bill_reminder_days" name="schedule_bill_reminder_days"
                                               value="{{ old('schedule_bill_reminder_days', $settings->schedule_bill_reminder_days) }}"
                                               min="1">
                                        @error('schedule_bill_reminder_days')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="schedule_bill_reminder_before_days" class="form-label">Erinnerung vor Fälligkeit (Tage)</label>
                                        <input type="number" class="form-control @error('schedule_bill_reminder_before_days') is-invalid @enderror"
                                               id="schedule_bill_reminder_before_days" name="schedule_bill_reminder_before_days"
                                               value="{{ old('schedule_bill_reminder_before_days', $settings->schedule_bill_reminder_before_days) }}"
                                               min="1">
                                        @error('schedule_bill_reminder_before_days')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card mb-3">
                            <div class="card-header">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox"
                                           id="schedule_item_reminder" name="schedule_item_reminder"
                                           value="1" {{ old('schedule_item_reminder', $settings->schedule_item_reminder) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="schedule_item_reminder">
                                        Artikelbestandserinnerung aktivieren
                                    </label>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label for="schedule_item_stock_days" class="form-label">Bestandsprüfung alle (Tage)</label>
                                    <input type="number" class="form-control @error('schedule_item_stock_days') is-invalid @enderror"
                                           id="schedule_item_stock_days" name="schedule_item_stock_days"
                                           value="{{ old('schedule_item_stock_days', $settings->schedule_item_stock_days) }}"
                                           min="1">
                                    @error('schedule_item_stock_days')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="schedule_time" class="form-label">Zeitplan Ausführungszeit</label>
                                <input type="time" class="form-control @error('schedule_time') is-invalid @enderror"
                                       id="schedule_time" name="schedule_time"
                                       value="{{ old('schedule_time', $settings->schedule_time) }}">
                                @error('schedule_time')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="cron_command" class="form-label">Cron-Befehl</label>
                                <input type="text" class="form-control" id="cron_command" name="cron_command"
                                       value="{{ old('cron_command', $settings->cron_command) }}" readonly>
                                <div class="form-text">Kopieren Sie diesen Befehl in Ihre Cron-Konfiguration</div>
                            </div>
                        </div>
                    </div>

                    <!-- Darstellung Tab -->
                    <div class="tab-pane fade" id="darstellung" role="tabpanel">
                        <h4 class="mb-4">Darstellung</h4>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="theme" class="form-label">Design</label>
                                <select class="form-select @error('theme') is-invalid @enderror"
                                        id="theme" name="theme">
                                    <option value="light" {{ old('theme', $settings->theme) == 'light' ? 'selected' : '' }}>Hell</option>
                                    <option value="dark" {{ old('theme', $settings->theme) == 'dark' ? 'selected' : '' }}>Dunkel</option>
                                </select>
                                @error('theme')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="items_per_page" class="form-label">Einträge pro Seite</label>
                                <select class="form-select @error('items_per_page') is-invalid @enderror"
                                        id="items_per_page" name="items_per_page">
                                    <option value="10" {{ old('items_per_page', $settings->items_per_page) == 10 ? 'selected' : '' }}>10</option>
                                    <option value="25" {{ old('items_per_page', $settings->items_per_page) == 25 ? 'selected' : '' }}>25</option>
                                    <option value="50" {{ old('items_per_page', $settings->items_per_page) == 50 ? 'selected' : '' }}>50</option>
                                    <option value="100" {{ old('items_per_page', $settings->items_per_page) == 100 ? 'selected' : '' }}>100</option>
                                </select>
                                @error('items_per_page')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox"
                                       id="use_gravatar" name="use_gravatar"
                                       value="1" {{ old('use_gravatar', $settings->use_gravatar) ? 'checked' : '' }}>
                                <label class="form-check-label" for="use_gravatar">
                                    Gravatar verwenden
                                </label>
                                <div class="form-text">Profilbilder von Gravatar.com verwenden</div>
                            </div>
                        </div>
                    </div>

                    <!-- System Tab -->
                    <div class="tab-pane fade" id="system" role="tabpanel">
                        <h4 class="mb-4">System</h4>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="session_driver" class="form-label">Session-Treiber</label>
                                <select class="form-select @error('session_driver') is-invalid @enderror"
                                        id="session_driver" name="session_driver">
                                    <option value="file" {{ old('session_driver', $settings->session_driver) == 'file' ? 'selected' : '' }}>Datei</option>
                                    <option value="cookie" {{ old('session_driver', $settings->session_driver) == 'cookie' ? 'selected' : '' }}>Cookie</option>
                                    <option value="database" {{ old('session_driver', $settings->session_driver) == 'database' ? 'selected' : '' }}>Datenbank</option>
                                    <option value="memcached" {{ old('session_driver', $settings->session_driver) == 'memcached' ? 'selected' : '' }}>Memcached</option>
                                    <option value="redis" {{ old('session_driver', $settings->session_driver) == 'redis' ? 'selected' : '' }}>Redis</option>
                                </select>
                                @error('session_driver')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="session_lifetime" class="form-label">Session-Lebensdauer (Minuten)</label>
                                <input type="number" class="form-control @error('session_lifetime') is-invalid @enderror"
                                       id="session_lifetime" name="session_lifetime"
                                       value="{{ old('session_lifetime', $settings->session_lifetime) }}"
                                       min="1">
                                @error('session_lifetime')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="max_file_size" class="form-label">Maximale Dateigröße (KB)</label>
                                <input type="number" class="form-control @error('max_file_size') is-invalid @enderror"
                                       id="max_file_size" name="max_file_size"
                                       value="{{ old('max_file_size', $settings->max_file_size) }}"
                                       min="1">
                                @error('max_file_size')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="allowed_file_types" class="form-label">Erlaubte Dateitypen</label>
                                <input type="text" class="form-control @error('allowed_file_types') is-invalid @enderror"
                                       id="allowed_file_types" name="allowed_file_types"
                                       value="{{ old('allowed_file_types', $settings->allowed_file_types) }}"
                                       placeholder="jpg,jpeg,png,gif,pdf">
                                <div class="form-text">Durch Komma getrennt</div>
                                @error('allowed_file_types')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Submit Button -->
                <div class="mt-4 border-top pt-4">
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('dashboard') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Zurück
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle"></i> Einstellungen speichern
                        </button>
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Toggle SMTP/Sendmail settings visibility based on email protocol
    const emailProtocol = document.getElementById('email_protocol');
    const smtpSettings = document.getElementById('smtp-settings');
    const sendmailSettings = document.getElementById('sendmail-settings');

    function toggleEmailSettings() {
        const protocol = emailProtocol.value;

        if (protocol === 'smtp') {
            smtpSettings.style.display = 'block';
            sendmailSettings.style.display = 'none';
        } else if (protocol === 'sendmail') {
            smtpSettings.style.display = 'none';
            sendmailSettings.style.display = 'block';
        } else {
            smtpSettings.style.display = 'none';
            sendmailSettings.style.display = 'none';
        }
    }

    emailProtocol.addEventListener('change', toggleEmailSettings);
    toggleEmailSettings(); // Initialize on page load
});
</script>

<style>
    .nav-tabs .nav-link {
        color: #495057;
    }

    .nav-tabs .nav-link.active {
        font-weight: 600;
    }

    .nav-tabs .nav-link i {
        margin-right: 5px;
    }
</style>
@endsection

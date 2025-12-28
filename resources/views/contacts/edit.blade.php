@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h2>{{ $contact->name }} bearbeiten</h2>
        </div>
    </div>

    <!-- Tabs -->
    <ul class="nav nav-tabs mb-4" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="billing-tab" data-bs-toggle="tab" data-bs-target="#billing" type="button" role="tab">
                Rechnung an
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="shipping-tab" data-bs-toggle="tab" data-bs-target="#shipping" type="button" role="tab">
                Liefern an
            </button>
        </li>
    </ul>

    <form action="{{ route('contacts.update', $contact) }}" method="POST">
        @csrf
        @method('PUT')
        <input type="hidden" name="type" value="{{ $contact->type }}">

        <!-- Tab Content -->
        <div class="tab-content">
            <!-- Rechnung an (Billing Address) -->
            <div class="tab-pane fade show active" id="billing" role="tabpanel">
                <div class="row">
                    <!-- Name -->
                    <div class="col-md-6 mb-3">
                        <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-person"></i></span>
                            <input type="text" class="form-control @error('name') is-invalid @enderror"
                                   id="name" name="name" value="{{ old('name', $contact->name) }}" placeholder="Name angeben" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- E-Mail -->
                    <div class="col-md-6 mb-3">
                        <label for="email" class="form-label">E-Mail</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                            <input type="email" class="form-control @error('email') is-invalid @enderror"
                                   id="email" name="email" value="{{ old('email', $contact->email) }}" placeholder="E-Mail angeben">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- USt-IdNr. -->
                    <div class="col-md-6 mb-3">
                        <label for="tax_number" class="form-label">USt-IdNr.</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-percent"></i></span>
                            <input type="text" class="form-control @error('tax_number') is-invalid @enderror"
                                   id="tax_number" name="tax_number" value="{{ old('tax_number', $contact->tax_number) }}" placeholder="USt-IdNr. angeben">
                            @error('tax_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Währung -->
                    <div class="col-md-6 mb-3">
                        <label for="currency_id" class="form-label">Währung <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-currency-exchange"></i></span>
                            <select class="form-select @error('currency_id') is-invalid @enderror"
                                    id="currency_id" name="currency_id">
                                <option value="">- Währung auswählen -</option>
                                @foreach($currencies as $currency)
                                    <option value="{{ $currency->id }}" {{ old('currency_id', $contact->currency_id) == $currency->id ? 'selected' : '' }}>
                                        {{ $currency->code }} - {{ $currency->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('currency_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Telefon -->
                    <div class="col-md-6 mb-3">
                        <label for="phone" class="form-label">Telefon</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-telephone"></i></span>
                            <input type="text" class="form-control @error('phone') is-invalid @enderror"
                                   id="phone" name="phone" value="{{ old('phone', $contact->phone) }}" placeholder="Telefon angeben">
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Webseite -->
                    <div class="col-md-6 mb-3">
                        <label for="website" class="form-label">Webseite</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-globe"></i></span>
                            <input type="url" class="form-control @error('website') is-invalid @enderror"
                                   id="website" name="website" value="{{ old('website', $contact->website) }}" placeholder="Webseite angeben">
                            @error('website')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Adresse -->
                    <div class="col-12 mb-3">
                        <label for="billing_address" class="form-label">Adresse</label>
                        <textarea class="form-control @error('billing_address') is-invalid @enderror"
                                  id="billing_address" name="billing_address" rows="3" placeholder="Adresse angeben">{{ old('billing_address', $contact->billing_address) }}</textarea>
                        @error('billing_address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Stadt -->
                    <div class="col-md-3 mb-3">
                        <label for="billing_city" class="form-label">Stadt</label>
                        <input type="text" class="form-control @error('billing_city') is-invalid @enderror"
                               id="billing_city" name="billing_city" value="{{ old('billing_city', $contact->billing_city) }}">
                        @error('billing_city')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- PLZ -->
                    <div class="col-md-3 mb-3">
                        <label for="billing_zip_code" class="form-label">PLZ</label>
                        <input type="text" class="form-control @error('billing_zip_code') is-invalid @enderror"
                               id="billing_zip_code" name="billing_zip_code" value="{{ old('billing_zip_code', $contact->billing_zip_code) }}">
                        @error('billing_zip_code')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Bundesland -->
                    <div class="col-md-3 mb-3">
                        <label for="billing_state" class="form-label">Bundesland</label>
                        <input type="text" class="form-control @error('billing_state') is-invalid @enderror"
                               id="billing_state" name="billing_state" value="{{ old('billing_state', $contact->billing_state) }}">
                        @error('billing_state')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Land -->
                    <div class="col-md-3 mb-3">
                        <label for="billing_country" class="form-label">Land</label>
                        <input type="text" class="form-control @error('billing_country') is-invalid @enderror"
                               id="billing_country" name="billing_country" value="{{ old('billing_country', $contact->billing_country) }}">
                        @error('billing_country')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    @if($contact->type === 'customer')
                    <!-- Kundengruppe -->
                    <div class="col-md-6 mb-3">
                        <label for="customer_group_id" class="form-label">Kundengruppe <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-people"></i></span>
                            <select class="form-select @error('customer_group_id') is-invalid @enderror"
                                    id="customer_group_id" name="customer_group_id">
                                @foreach($customerGroups as $group)
                                    <option value="{{ $group->id }}" {{ old('customer_group_id', $contact->customer_group_id) == $group->id ? 'selected' : '' }}>
                                        {{ $group->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('customer_group_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Liefern an (Shipping Address) -->
            <div class="tab-pane fade" id="shipping" role="tabpanel">
                <div class="mb-3">
                    <button type="button" class="btn btn-sm btn-outline-secondary" id="copyBillingAddress">
                        <i class="bi bi-copy"></i> Von Rechnung kopieren
                    </button>
                </div>

                <div class="row">
                    <!-- Shipping Address -->
                    <div class="col-12 mb-3">
                        <label for="shipping_address" class="form-label">Adresse</label>
                        <textarea class="form-control @error('shipping_address') is-invalid @enderror"
                                  id="shipping_address" name="shipping_address" rows="3" placeholder="Adresse angeben">{{ old('shipping_address', $contact->attributes['shipping_address'] ?? '') }}</textarea>
                        <small class="text-muted">Leer lassen, um Rechnungsadresse zu verwenden</small>
                        @error('shipping_address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Stadt -->
                    <div class="col-md-3 mb-3">
                        <label for="shipping_city" class="form-label">Stadt</label>
                        <input type="text" class="form-control @error('shipping_city') is-invalid @enderror"
                               id="shipping_city" name="shipping_city" value="{{ old('shipping_city', $contact->attributes['shipping_city'] ?? '') }}">
                        @error('shipping_city')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- PLZ -->
                    <div class="col-md-3 mb-3">
                        <label for="shipping_zip_code" class="form-label">PLZ</label>
                        <input type="text" class="form-control @error('shipping_zip_code') is-invalid @enderror"
                               id="shipping_zip_code" name="shipping_zip_code" value="{{ old('shipping_zip_code', $contact->attributes['shipping_zip_code'] ?? '') }}">
                        @error('shipping_zip_code')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Bundesland -->
                    <div class="col-md-3 mb-3">
                        <label for="shipping_state" class="form-label">Bundesland</label>
                        <input type="text" class="form-control @error('shipping_state') is-invalid @enderror"
                               id="shipping_state" name="shipping_state" value="{{ old('shipping_state', $contact->attributes['shipping_state'] ?? '') }}">
                        @error('shipping_state')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Land -->
                    <div class="col-md-3 mb-3">
                        <label for="shipping_country" class="form-label">Land</label>
                        <input type="text" class="form-control @error('shipping_country') is-invalid @enderror"
                               id="shipping_country" name="shipping_country" value="{{ old('shipping_country', $contact->attributes['shipping_country'] ?? '') }}">
                        @error('shipping_country')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <hr class="my-4">

        <!-- Additional Fields -->
        <div class="row">
            <!-- Aktiviert -->
            <div class="col-md-6 mb-3">
                <label class="form-label d-block">Aktiviert</label>
                <div class="btn-group" role="group">
                    <input type="radio" class="btn-check" name="enabled" id="enabled_yes" value="1" {{ old('enabled', $contact->enabled) ? 'checked' : '' }}>
                    <label class="btn btn-outline-success" for="enabled_yes">Ja</label>

                    <input type="radio" class="btn-check" name="enabled" id="enabled_no" value="0" {{ !old('enabled', $contact->enabled) ? 'checked' : '' }}>
                    <label class="btn btn-outline-secondary" for="enabled_no">Nein</label>
                </div>
            </div>

            <!-- Referenz -->
            <div class="col-md-6 mb-3">
                <label for="reference" class="form-label">Referenz</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-file-text"></i></span>
                    <input type="text" class="form-control @error('reference') is-invalid @enderror"
                           id="reference" name="reference" value="{{ old('reference', $contact->reference) }}" placeholder="Referenz angeben">
                    @error('reference')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="d-flex justify-content-start gap-2 mt-4">
            <button type="submit" class="btn btn-success">
                <i class="bi bi-save"></i> Speichern
            </button>
            <a href="{{ route('contacts.index', ['type' => $contact->type]) }}" class="btn btn-secondary">
                Abbrechen
            </a>
        </div>
    </form>
</div>

<script>
document.getElementById('copyBillingAddress').addEventListener('click', function() {
    document.getElementById('shipping_address').value = document.getElementById('billing_address').value;
    document.getElementById('shipping_city').value = document.getElementById('billing_city').value;
    document.getElementById('shipping_zip_code').value = document.getElementById('billing_zip_code').value;
    document.getElementById('shipping_state').value = document.getElementById('billing_state').value;
    document.getElementById('shipping_country').value = document.getElementById('billing_country').value;
});
</script>
@endsection

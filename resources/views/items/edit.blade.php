@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h2>{{ $item->name }} bearbeiten</h2>
        </div>
    </div>

    <form action="{{ route('items.update', $item) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <input type="hidden" name="type" value="{{ $item->type }}">

        <div class="row">
            <!-- Name -->
            <div class="col-md-6 mb-3">
                <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-box"></i></span>
                    <input type="text" class="form-control @error('name') is-invalid @enderror"
                           id="name" name="name" value="{{ old('name', $item->name) }}" placeholder="Name angeben" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- SKU -->
            <div class="col-md-6 mb-3">
                <label for="sku" class="form-label">SKU</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-upc"></i></span>
                    <input type="text" class="form-control @error('sku') is-invalid @enderror"
                           id="sku" name="sku" value="{{ old('sku', $item->sku) }}" placeholder="SKU angeben">
                    @error('sku')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Description -->
            <div class="col-12 mb-3">
                <label for="description" class="form-label">Beschreibung</label>
                <textarea class="form-control @error('description') is-invalid @enderror"
                          id="description" name="description" rows="3" placeholder="Beschreibung angeben">{{ old('description', $item->description) }}</textarea>
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12"><hr class="my-3"></div>
            <div class="col-12 mb-3">
                <h5>Preise</h5>
            </div>

            <!-- Verkaufpreis -->
            <div class="col-md-3 mb-3">
                <label for="sale_price" class="form-label">Verkaufpreis <span class="text-danger">*</span></label>
                <div class="input-group">
                    <span class="input-group-text">€</span>
                    <input type="number" step="0.0001" class="form-control @error('sale_price') is-invalid @enderror"
                           id="sale_price" name="sale_price" value="{{ old('sale_price', $item->sale_price) }}" required>
                    @error('sale_price')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Ebay Preis -->
            <div class="col-md-3 mb-3">
                <label for="ebay_price" class="form-label">Ebay Preis <span class="text-danger">*</span></label>
                <div class="input-group">
                    <span class="input-group-text">€</span>
                    <input type="number" step="0.0001" class="form-control @error('ebay_price') is-invalid @enderror"
                           id="ebay_price" name="ebay_price" value="{{ old('ebay_price', $item->ebay_price) }}" required>
                    @error('ebay_price')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Amazon Preis -->
            <div class="col-md-3 mb-3">
                <label for="amazon_price" class="form-label">Amazon Preis <span class="text-danger">*</span></label>
                <div class="input-group">
                    <span class="input-group-text">€</span>
                    <input type="number" step="0.0001" class="form-control @error('amazon_price') is-invalid @enderror"
                           id="amazon_price" name="amazon_price" value="{{ old('amazon_price', $item->amazon_price) }}" required>
                    @error('amazon_price')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Einkaufspreis -->
            <div class="col-md-3 mb-3">
                <label for="purchase_price" class="form-label">Einkaufspreis</label>
                <div class="input-group">
                    <span class="input-group-text">€</span>
                    <input type="number" step="0.0001" class="form-control @error('purchase_price') is-invalid @enderror"
                           id="purchase_price" name="purchase_price" value="{{ old('purchase_price', $item->purchase_price) }}">
                    @error('purchase_price')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            @if($item->type === 'product')
            <div class="col-12"><hr class="my-3"></div>
            <div class="col-12 mb-3">
                <h5>Lagerbestand</h5>
            </div>

            <!-- Quantity -->
            <div class="col-md-6 mb-3">
                <label for="quantity" class="form-label">Menge</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-box-seam"></i></span>
                    <input type="number" class="form-control @error('quantity') is-invalid @enderror"
                           id="quantity" name="quantity" value="{{ old('quantity', $item->quantity) }}">
                    @error('quantity')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            @endif

            <div class="col-12"><hr class="my-3"></div>
            <div class="col-12 mb-3">
                <h5>Details</h5>
            </div>

            <!-- Category -->
            <div class="col-md-6 mb-3">
                <label for="category_id" class="form-label">Kategorie</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-tag"></i></span>
                    <select class="form-select @error('category_id') is-invalid @enderror"
                            id="category_id" name="category_id">
                        <option value="">- Kategorie auswählen -</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $item->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Tax -->
            <div class="col-md-6 mb-3">
                <label for="tax_id" class="form-label">Steuer</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-percent"></i></span>
                    <select class="form-select @error('tax_id') is-invalid @enderror"
                            id="tax_id" name="tax_id">
                        <option value="">- Steuer auswählen -</option>
                        @foreach($taxes as $tax)
                            <option value="{{ $tax->id }}" {{ old('tax_id', $item->tax_id) == $tax->id ? 'selected' : '' }}>
                                {{ $tax->name }} ({{ number_format($tax->rate, 2) }}%)
                            </option>
                        @endforeach
                    </select>
                    @error('tax_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Picture -->
            <div class="col-md-6 mb-3">
                <label for="picture" class="form-label">Bild</label>
                <input type="file" class="form-control @error('picture') is-invalid @enderror"
                       id="picture" name="picture" accept="image/*">
                @if($item->picture)
                    <small class="text-muted">Aktuelles Bild: {{ basename($item->picture) }}</small>
                @endif
                @error('picture')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Enabled -->
            <div class="col-md-6 mb-3">
                <label class="form-label d-block">Aktiviert</label>
                <div class="btn-group" role="group">
                    <input type="radio" class="btn-check" name="enabled" id="enabled_yes" value="1" {{ old('enabled', $item->enabled) == 1 ? 'checked' : '' }}>
                    <label class="btn btn-outline-success" for="enabled_yes">Ja</label>

                    <input type="radio" class="btn-check" name="enabled" id="enabled_no" value="0" {{ old('enabled', $item->enabled) == 0 ? 'checked' : '' }}>
                    <label class="btn btn-outline-secondary" for="enabled_no">Nein</label>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="d-flex justify-content-start gap-2 mt-4">
            <button type="submit" class="btn btn-success">
                <i class="bi bi-save"></i> Speichern
            </button>
            <a href="{{ route('items.index', ['type' => $item->type]) }}" class="btn btn-secondary">
                Abbrechen
            </a>
        </div>
    </form>
</div>
@endsection

@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h2>
                    <i class="bi bi-box-seam"></i> {{ $item->name }}
                </h2>
                <div>
                    <a href="{{ route('items.edit', $item) }}" class="btn btn-primary me-2">
                        <i class="bi bi-pencil"></i> Bearbeiten
                    </a>
                    <a href="{{ route('items.index', ['type' => $item->type]) }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Zurück
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Produktdetails</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <strong>Typ:</strong>
                        </div>
                        <div class="col-md-8">
                            @if($item->type === 'product')
                                <span class="badge bg-primary">Ürün</span>
                            @else
                                <span class="badge bg-info">Hizmet</span>
                            @endif
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <strong>SKU:</strong>
                        </div>
                        <div class="col-md-8">
                            {{ $item->sku ?? '-' }}
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <strong>Beschreibung:</strong>
                        </div>
                        <div class="col-md-8">
                            {{ $item->description ?? '-' }}
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <strong>Kategorie:</strong>
                        </div>
                        <div class="col-md-8">
                            @if($item->category)
                                <span class="badge" style="background-color: {{ $item->category->color }}">
                                    {{ $item->category->name }}
                                </span>
                            @else
                                -
                            @endif
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <strong>Status:</strong>
                        </div>
                        <div class="col-md-8">
                            @if($item->enabled)
                                <span class="badge bg-success">Aktiviert</span>
                            @else
                                <span class="badge bg-secondary">Deaktiviert</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Preise</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <strong>Verkaufpreis:</strong>
                        </div>
                        <div class="col-md-8">
                            <span class="fs-5 text-success">{{ number_format($item->sale_price, 2) }} €</span>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <strong>eBay Preis:</strong>
                        </div>
                        <div class="col-md-8">
                            <span class="fs-5">{{ number_format($item->ebay_price, 2) }} €</span>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <strong>Amazon Preis:</strong>
                        </div>
                        <div class="col-md-8">
                            <span class="fs-5">{{ number_format($item->amazon_price, 2) }} €</span>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <strong>Einkaufspreis:</strong>
                        </div>
                        <div class="col-md-8">
                            {{ number_format($item->purchase_price ?? 0, 2) }} €
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            @if($item->type === 'product')
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Inventar</h5>
                </div>
                <div class="card-body text-center">
                    <div class="mb-3">
                        <h1 class="display-3 {{ $item->quantity > 0 ? 'text-success' : 'text-danger' }}">
                            {{ $item->quantity }}
                        </h1>
                        <p class="text-muted">Verfügbare Menge</p>
                    </div>
                    @if($item->quantity <= 5 && $item->quantity > 0)
                        <div class="alert alert-warning" role="alert">
                            <i class="bi bi-exclamation-triangle"></i> Niedriger Lagerbestand!
                        </div>
                    @elseif($item->quantity == 0)
                        <div class="alert alert-danger" role="alert">
                            <i class="bi bi-x-circle"></i> Nicht vorrätig
                        </div>
                    @endif
                </div>
            </div>
            @endif

            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Steuer</h5>
                </div>
                <div class="card-body">
                    @if($item->tax)
                        <p class="mb-0">
                            <strong>{{ $item->tax->name }}</strong><br>
                            <span class="text-muted">{{ $item->tax->rate }}%</span>
                        </p>
                    @else
                        <p class="text-muted mb-0">Keine Steuer zugeordnet</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

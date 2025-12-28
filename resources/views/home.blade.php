@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Company Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="mb-1">{{ $company->name }}</h4>
                            <p class="text-muted mb-0">
                                <i class="bi bi-envelope"></i> {{ $company->email }} |
                                <i class="bi bi-phone"></i> {{ $company->phone }} |
                                <i class="bi bi-hash"></i> {{ $company->tax_number }}
                            </p>
                        </div>
                        <div>
                            <span class="badge bg-success">Aktif</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-2">
            <div class="card text-white bg-primary">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title">Para Birimleri</h6>
                            <h2 class="mb-0">{{ $stats['currencies'] }}</h2>
                        </div>
                        <div class="fs-1">
                            <i class="bi bi-currency-exchange"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card text-white bg-success">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title">Vergiler</h6>
                            <h2 class="mb-0">{{ $stats['taxes'] }}</h2>
                        </div>
                        <div class="fs-1">
                            <i class="bi bi-percent"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card text-white bg-info">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title">Kategoriler</h6>
                            <h2 class="mb-0">{{ $stats['categories'] }}</h2>
                        </div>
                        <div class="fs-1">
                            <i class="bi bi-folder"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card text-white bg-warning">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title">Müşteri/Tedarikçi</h6>
                            <h2 class="mb-0">{{ $stats['contacts'] }}</h2>
                        </div>
                        <div class="fs-1">
                            <i class="bi bi-people"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-dark">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title">Ürünler & Hizmetler</h6>
                            <h2 class="mb-0">{{ $stats['items'] }}</h2>
                            <small>{{ $stats['products'] }} Ürün | {{ $stats['services'] }} Hizmet</small>
                        </div>
                        <div class="fs-1">
                            <i class="bi bi-box-seam"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Items -->
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Ürünler & Hizmetler</h5>
                    <a href="{{ route('items.index') }}" class="btn btn-sm btn-dark text-white">Yönet</a>
                </div>
                <div class="card-body">
                    @if($items->count() > 0)
                        <div class="row mb-3">
                            <div class="col-6">
                                <div class="text-center p-3 border rounded">
                                    <i class="bi bi-box-seam fs-3 text-primary"></i>
                                    <h4 class="mb-0 mt-2">{{ $stats['products'] }}</h4>
                                    <small class="text-muted">Ürünler</small>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="text-center p-3 border rounded">
                                    <i class="bi bi-gear fs-3 text-info"></i>
                                    <h4 class="mb-0 mt-2">{{ $stats['services'] }}</h4>
                                    <small class="text-muted">Hizmetler</small>
                                </div>
                            </div>
                        </div>
                        <div class="list-group list-group-flush">
                            @foreach($items->take(5) as $item)
                                <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                                    <div>
                                        <strong>{{ $item->name }}</strong>
                                        @if($item->type === 'product')
                                            <span class="badge bg-primary">Ürün</span>
                                        @else
                                            <span class="badge bg-info">Hizmet</span>
                                        @endif
                                        @if($item->category)
                                            <span class="badge" style="background-color: {{ $item->category->color }}">
                                                {{ $item->category->name }}
                                            </span>
                                        @endif
                                        <br><small class="text-muted">
                                            Verkauf: {{ number_format($item->sale_price, 2) }} € |
                                            @if($item->type === 'product')
                                                Stok: {{ $item->quantity }}
                                            @else
                                                -
                                            @endif
                                        </small>
                                    </div>
                                    @if($item->enabled)
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-secondary">Pasif</span>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                        @if($items->count() > 5)
                            <div class="text-center mt-3">
                                <a href="{{ route('items.index') }}" class="btn btn-sm btn-outline-dark">Tümünü Gör ({{ $items->count() }})</a>
                            </div>
                        @endif
                    @else
                        <p class="text-muted text-center py-3">
                            Henüz ürün veya hizmet eklenmemiş.
                        </p>
                        <div class="d-flex gap-2 justify-content-center">
                            <a href="{{ route('items.create', ['type' => 'product']) }}" class="btn btn-sm btn-primary">
                                <i class="bi bi-plus-circle"></i> Ürün Ekle
                            </a>
                            <a href="{{ route('items.create', ['type' => 'service']) }}" class="btn btn-sm btn-info text-white">
                                <i class="bi bi-plus-circle"></i> Hizmet Ekle
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Contacts -->
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Müşteriler & Tedarikçiler</h5>
                    <a href="{{ route('contacts.index') }}" class="btn btn-sm btn-warning text-white">Yönet</a>
                </div>
                <div class="card-body">
                    @if($contacts->count() > 0)
                        <div class="row mb-3">
                            <div class="col-6">
                                <div class="text-center p-3 border rounded">
                                    <i class="bi bi-person-check fs-3 text-primary"></i>
                                    <h4 class="mb-0 mt-2">{{ $stats['customers'] }}</h4>
                                    <small class="text-muted">Müşteriler</small>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="text-center p-3 border rounded">
                                    <i class="bi bi-truck fs-3 text-success"></i>
                                    <h4 class="mb-0 mt-2">{{ $stats['vendors'] }}</h4>
                                    <small class="text-muted">Tedarikçiler</small>
                                </div>
                            </div>
                        </div>
                        <div class="list-group list-group-flush">
                            @foreach($contacts->take(5) as $contact)
                                <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                                    <div>
                                        <strong>{{ $contact->name }}</strong>
                                        @if($contact->type === 'customer')
                                            <span class="badge bg-primary">Müşteri</span>
                                        @else
                                            <span class="badge bg-success">Tedarikçi</span>
                                        @endif
                                        <br><small class="text-muted">{{ $contact->email ?? $contact->phone ?? '-' }}</small>
                                    </div>
                                    @if($contact->enabled)
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-secondary">Pasif</span>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                        @if($contacts->count() > 5)
                            <div class="text-center mt-3">
                                <a href="{{ route('contacts.index') }}" class="btn btn-sm btn-outline-warning">Tümünü Gör ({{ $contacts->count() }})</a>
                            </div>
                        @endif
                    @else
                        <p class="text-muted text-center py-3">
                            Henüz müşteri veya tedarikçi eklenmemiş.
                        </p>
                        <div class="d-flex gap-2 justify-content-center">
                            <a href="{{ route('contacts.create', ['type' => 'customer']) }}" class="btn btn-sm btn-primary">
                                <i class="bi bi-plus-circle"></i> Müşteri Ekle
                            </a>
                            <a href="{{ route('contacts.create', ['type' => 'vendor']) }}" class="btn btn-sm btn-success">
                                <i class="bi bi-plus-circle"></i> Tedarikçi Ekle
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Invoices -->
        <div class="col-md-12 mb-4">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Faturalar</h5>
                    <a href="{{ route('invoices.index') }}" class="btn btn-sm btn-danger">Yönet</a>
                </div>
                <div class="card-body">
                    @if($invoices->count() > 0)
                        <div class="row mb-3">
                            <div class="col-md-2">
                                <div class="text-center p-3 border rounded bg-light">
                                    <i class="bi bi-file-earmark-text fs-3 text-primary"></i>
                                    <h5 class="mb-0 mt-2">{{ $stats['invoices'] }}</h5>
                                    <small class="text-muted">Toplam</small>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="text-center p-3 border rounded">
                                    <i class="bi bi-pencil-square fs-3 text-secondary"></i>
                                    <h5 class="mb-0 mt-2">{{ $stats['invoices_draft'] }}</h5>
                                    <small class="text-muted">Taslak</small>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="text-center p-3 border rounded">
                                    <i class="bi bi-send fs-3 text-info"></i>
                                    <h5 class="mb-0 mt-2">{{ $stats['invoices_sent'] }}</h5>
                                    <small class="text-muted">Gönderildi</small>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="text-center p-3 border rounded">
                                    <i class="bi bi-check-circle fs-3 text-success"></i>
                                    <h5 class="mb-0 mt-2">{{ $stats['invoices_paid'] }}</h5>
                                    <small class="text-muted">Ödendi</small>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="text-center p-3 border rounded bg-danger text-white">
                                    <i class="bi bi-exclamation-triangle fs-3"></i>
                                    <h5 class="mb-0 mt-2">{{ $stats['invoices_overdue'] }}</h5>
                                    <small>Vadesi Geçmiş</small>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="text-center p-3 border rounded bg-success text-white">
                                    <i class="bi bi-currency-euro fs-3"></i>
                                    <h5 class="mb-0 mt-2">{{ number_format($stats['total_paid'], 0) }}</h5>
                                    <small>Tahsil Edilen</small>
                                </div>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-sm table-hover">
                                <thead>
                                    <tr>
                                        <th>Fatura No</th>
                                        <th>Müşteri</th>
                                        <th>Tarih</th>
                                        <th>Vade</th>
                                        <th class="text-end">Tutar</th>
                                        <th>Durum</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($invoices->take(5) as $invoice)
                                        <tr>
                                            <td>
                                                <a href="{{ route('invoices.show', $invoice) }}">
                                                    <strong>{{ $invoice->invoice_number }}</strong>
                                                </a>
                                            </td>
                                            <td>{{ $invoice->contact->name }}</td>
                                            <td>{{ $invoice->invoiced_at->format('d.m.Y') }}</td>
                                            <td>
                                                {{ $invoice->due_at->format('d.m.Y') }}
                                                @if($invoice->isOverdue())
                                                    <i class="bi bi-exclamation-triangle text-danger"></i>
                                                @endif
                                            </td>
                                            <td class="text-end">
                                                <strong>{{ number_format($invoice->total, 2) }} {{ $invoice->currency->code }}</strong>
                                            </td>
                                            <td>
                                                <span class="badge {{ $invoice->getStatusBadgeClass() }}">
                                                    {{ $invoice->getStatusLabel() }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @if($invoices->count() > 5)
                            <div class="text-center mt-3">
                                <a href="{{ route('invoices.index') }}" class="btn btn-sm btn-outline-danger">Tümünü Gör ({{ $invoices->count() }})</a>
                            </div>
                        @endif
                    @else
                        <p class="text-muted text-center py-3">
                            Henüz fatura eklenmemiş.
                        </p>
                        <div class="text-center">
                            <a href="{{ route('invoices.create') }}" class="btn btn-sm btn-danger">
                                <i class="bi bi-plus-circle"></i> İlk Faturayı Ekle
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Bills (Gider Faturaları) -->
        <div class="col-md-12 mb-4">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Gider Faturaları</h5>
                    <a href="{{ route('bills.index') }}" class="btn btn-sm btn-warning">Yönet</a>
                </div>
                <div class="card-body">
                    @if($bills->count() > 0)
                        <div class="row mb-3">
                            <div class="col-md-2">
                                <div class="text-center p-3 border rounded bg-light">
                                    <i class="bi bi-receipt fs-3 text-warning"></i>
                                    <h5 class="mb-0 mt-2">{{ $stats['bills'] }}</h5>
                                    <small class="text-muted">Toplam</small>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="text-center p-3 border rounded">
                                    <i class="bi bi-pencil-square fs-3 text-secondary"></i>
                                    <h5 class="mb-0 mt-2">{{ $stats['bills_draft'] }}</h5>
                                    <small class="text-muted">Taslak</small>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="text-center p-3 border rounded">
                                    <i class="bi bi-inbox fs-3 text-info"></i>
                                    <h5 class="mb-0 mt-2">{{ $stats['bills_received'] }}</h5>
                                    <small class="text-muted">Alındı</small>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="text-center p-3 border rounded">
                                    <i class="bi bi-check-circle fs-3 text-success"></i>
                                    <h5 class="mb-0 mt-2">{{ $stats['bills_paid'] }}</h5>
                                    <small class="text-muted">Ödendi</small>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="text-center p-3 border rounded bg-danger text-white">
                                    <i class="bi bi-exclamation-triangle fs-3"></i>
                                    <h5 class="mb-0 mt-2">{{ $stats['bills_overdue'] }}</h5>
                                    <small>Vadesi Geçmiş</small>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="text-center p-3 border rounded bg-warning text-white">
                                    <i class="bi bi-currency-euro fs-3"></i>
                                    <h5 class="mb-0 mt-2">{{ number_format($stats['total_bills_paid'], 0) }}</h5>
                                    <small>Ödenen</small>
                                </div>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-sm table-hover">
                                <thead>
                                    <tr>
                                        <th>Fatura No</th>
                                        <th>Tedarikçi</th>
                                        <th>Tarih</th>
                                        <th>Vade</th>
                                        <th class="text-end">Tutar</th>
                                        <th>Durum</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($bills->take(5) as $bill)
                                        <tr>
                                            <td>
                                                <a href="{{ route('bills.show', $bill) }}">
                                                    <strong>{{ $bill->bill_number }}</strong>
                                                </a>
                                            </td>
                                            <td>{{ $bill->contact->name }}</td>
                                            <td>{{ $bill->billed_at->format('d.m.Y') }}</td>
                                            <td>
                                                {{ $bill->due_at->format('d.m.Y') }}
                                                @if($bill->isOverdue())
                                                    <i class="bi bi-exclamation-triangle text-danger"></i>
                                                @endif
                                            </td>
                                            <td class="text-end">
                                                <strong>{{ number_format($bill->total, 2) }} {{ $bill->currency->code }}</strong>
                                            </td>
                                            <td>
                                                <span class="badge {{ $bill->getStatusBadgeClass() }}">
                                                    {{ $bill->getStatusLabel() }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @if($bills->count() > 5)
                            <div class="text-center mt-3">
                                <a href="{{ route('bills.index') }}" class="btn btn-sm btn-outline-warning">Tümünü Gör ({{ $bills->count() }})</a>
                            </div>
                        @endif
                    @else
                        <p class="text-muted text-center py-3">
                            Henüz gider faturası eklenmemiş.
                        </p>
                        <div class="text-center">
                            <a href="{{ route('bills.create') }}" class="btn btn-sm btn-warning">
                                <i class="bi bi-plus-circle"></i> İlk Gider Faturasını Ekle
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Currencies -->
        <div class="col-md-3 mb-4">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Para Birimleri</h5>
                    <a href="{{ route('currencies.index') }}" class="btn btn-sm btn-primary">Yönet</a>
                </div>
                <div class="card-body">
                    @if($currencies->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($currencies as $currency)
                                <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                                    <div>
                                        <strong>{{ $currency->code }}</strong> - {{ $currency->name }}
                                        <br><small class="text-muted">Kur: {{ $currency->rate }}</small>
                                    </div>
                                    <span class="badge bg-primary">{{ $currency->symbol }}</span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted">Henüz para birimi eklenmemiş.</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Taxes -->
        <div class="col-md-3 mb-4">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Vergiler</h5>
                    <a href="{{ route('taxes.index') }}" class="btn btn-sm btn-success">Yönet</a>
                </div>
                <div class="card-body">
                    @if($taxes->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($taxes as $tax)
                                <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                                    <div>
                                        <strong>{{ $tax->name }}</strong>
                                        <br><small class="text-muted">{{ $tax->type }}</small>
                                    </div>
                                    <span class="badge bg-success">{{ $tax->rate }}%</span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted">Henüz vergi eklenmemiş.</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Categories -->
        <div class="col-md-3 mb-4">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Kategoriler</h5>
                    <a href="{{ route('categories.index') }}" class="btn btn-sm btn-info text-white">Yönet</a>
                </div>
                <div class="card-body">
                    @if($categories->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($categories as $category)
                                <div class="list-group-item px-0">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <span style="display:inline-block;width:12px;height:12px;background:{{ $category->color }};border-radius:3px;"></span>
                                            <strong>{{ $category->name }}</strong>
                                            <span class="badge bg-secondary">{{ $category->type }}</span>
                                        </div>
                                    </div>
                                    @if($category->children->count() > 0)
                                        <small class="text-muted">Alt kategoriler: {{ $category->children->count() }}</small>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted">Henüz kategori eklenmemiş.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap Icons CDN -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
@endsection

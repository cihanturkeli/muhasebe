@extends('layouts.app')

@section('content')
<style>
.dropdown-menu {
    min-width: 12rem;
}
.dropdown-item i {
    width: 1.25rem;
    margin-right: 0.5rem;
}

/* Sortable column headers */
.sortable-header {
    cursor: pointer;
    user-select: none;
    position: relative;
    padding-right: 1.5rem !important;
}

.sortable-header:hover {
    background-color: rgba(0, 0, 0, 0.05);
}

.sort-icon {
    position: absolute;
    right: 0.5rem;
    top: 50%;
    transform: translateY(-50%);
    opacity: 0.3;
    font-size: 0.75rem;
}

.sortable-header.active .sort-icon {
    opacity: 1;
}

/* Responsive table styles */
@media (min-width: 992px) {
    .table-responsive {
        overflow-x: visible;
    }
}

@media (max-width: 1400px) {
    .table td, .table th {
        font-size: 0.875rem;
        padding: 0.5rem;
    }
}

@media (max-width: 991px) {
    .table-responsive {
        overflow-x: auto;
    }
    .table {
        min-width: 1200px;
    }
    .table td, .table th {
        white-space: nowrap;
        font-size: 0.8125rem;
        padding: 0.4rem;
    }
}

@media (max-width: 576px) {
    .table {
        min-width: 1000px;
    }
    .table td, .table th {
        font-size: 0.75rem;
        padding: 0.3rem;
    }
}
</style>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h2>
                    @if($type === 'product')
                        Ürünler
                    @elseif($type === 'service')
                        Hizmetler
                    @else
                        Tüm Ürünler & Hizmetler
                    @endif
                </h2>
                <div>
                    <a href="{{ route('items.create', ['type' => 'product']) }}" class="btn btn-primary me-2">
                        <i class="bi bi-plus-circle"></i> Yeni Ürün
                    </a>
                    <a href="{{ route('items.create', ['type' => 'service']) }}" class="btn btn-info text-white">
                        <i class="bi bi-plus-circle"></i> Yeni Hizmet
                    </a>
                </div>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Filter Tabs -->
    <ul class="nav nav-tabs mb-3">
        <li class="nav-item">
            <a class="nav-link {{ $type === 'all' ? 'active' : '' }}" href="{{ route('items.index', ['type' => 'all']) }}">
                Tümü ({{ $items->count() }})
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ $type === 'product' ? 'active' : '' }}" href="{{ route('items.index', ['type' => 'product']) }}">
                Ürünler ({{ $company->items()->products()->count() }})
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ $type === 'service' ? 'active' : '' }}" href="{{ route('items.index', ['type' => 'service']) }}">
                Hizmetler ({{ $company->items()->services()->count() }})
            </a>
        </li>
    </ul>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <!-- Search and Filter Bar -->
                    <form method="GET" action="{{ route('items.index') }}" class="mb-3">
                        <input type="hidden" name="type" value="{{ $type }}">
                        <input type="hidden" name="sort_by" value="{{ $sortBy ?? 'name' }}">
                        <input type="hidden" name="sort_order" value="{{ $sortOrder ?? 'asc' }}">

                        <div class="row g-2">
                            <div class="col-md-5">
                                <label class="form-label small">Suchen:</label>
                                <input type="text"
                                       name="search"
                                       class="form-control"
                                       placeholder="Suchbegriff eingeben.."
                                       value="{{ $search ?? '' }}">
                            </div>
                            <div class="col-md-5">
                                <label class="form-label small">- Kategorie auswählen -</label>
                                <select name="category_id" class="form-select">
                                    <option value="">- Alle Kategorien -</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ ($categoryId ?? '') == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="bi bi-funnel"></i> Filter
                                </button>
                            </div>
                        </div>
                        @if($search || $categoryId)
                            <div class="mt-2">
                                <a href="{{ route('items.index', ['type' => $type]) }}" class="btn btn-sm btn-outline-secondary">
                                    <i class="bi bi-x-circle"></i> Filter zurücksetzen
                                </a>
                            </div>
                        @endif
                    </form>

                    @if($items->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover table-nowrap">
                                <thead>
                                    <tr>
                                        <th style="width: 5%;">Tip</th>
                                        <th style="width: 20%;" class="sortable-header {{ ($sortBy ?? 'name') === 'name' ? 'active' : '' }}"
                                            onclick="sortTable('name', '{{ ($sortBy ?? 'name') === 'name' && ($sortOrder ?? 'asc') === 'asc' ? 'desc' : 'asc' }}')">
                                            İsim
                                            <i class="bi bi-{{ ($sortBy ?? 'name') === 'name' && ($sortOrder ?? 'asc') === 'asc' ? 'sort-alpha-down' : 'sort-alpha-up' }} sort-icon"></i>
                                        </th>
                                        <th style="width: 10%;" class="sortable-header {{ ($sortBy ?? '') === 'sku' ? 'active' : '' }}"
                                            onclick="sortTable('sku', '{{ ($sortBy ?? '') === 'sku' && ($sortOrder ?? 'asc') === 'asc' ? 'desc' : 'asc' }}')">
                                            SKU
                                            <i class="bi bi-{{ ($sortBy ?? '') === 'sku' && ($sortOrder ?? 'asc') === 'asc' ? 'sort-alpha-down' : 'sort-alpha-up' }} sort-icon"></i>
                                        </th>
                                        <th style="width: 10%;" class="sortable-header {{ ($sortBy ?? '') === 'sale_price' ? 'active' : '' }}"
                                            onclick="sortTable('sale_price', '{{ ($sortBy ?? '') === 'sale_price' && ($sortOrder ?? 'asc') === 'asc' ? 'desc' : 'asc' }}')">
                                            Verkaufpreis
                                            <i class="bi bi-{{ ($sortBy ?? '') === 'sale_price' && ($sortOrder ?? 'asc') === 'asc' ? 'sort-numeric-down' : 'sort-numeric-up' }} sort-icon"></i>
                                        </th>
                                        <th style="width: 10%;" class="sortable-header {{ ($sortBy ?? '') === 'ebay_price' ? 'active' : '' }}"
                                            onclick="sortTable('ebay_price', '{{ ($sortBy ?? '') === 'ebay_price' && ($sortOrder ?? 'asc') === 'asc' ? 'desc' : 'asc' }}')">
                                            Ebay Preis
                                            <i class="bi bi-{{ ($sortBy ?? '') === 'ebay_price' && ($sortOrder ?? 'asc') === 'asc' ? 'sort-numeric-down' : 'sort-numeric-up' }} sort-icon"></i>
                                        </th>
                                        <th style="width: 10%;" class="sortable-header {{ ($sortBy ?? '') === 'amazon_price' ? 'active' : '' }}"
                                            onclick="sortTable('amazon_price', '{{ ($sortBy ?? '') === 'amazon_price' && ($sortOrder ?? 'asc') === 'asc' ? 'desc' : 'asc' }}')">
                                            Amazon Preis
                                            <i class="bi bi-{{ ($sortBy ?? '') === 'amazon_price' && ($sortOrder ?? 'asc') === 'asc' ? 'sort-numeric-down' : 'sort-numeric-up' }} sort-icon"></i>
                                        </th>
                                        <th style="width: 8%;" class="sortable-header {{ ($sortBy ?? '') === 'quantity' ? 'active' : '' }}"
                                            onclick="sortTable('quantity', '{{ ($sortBy ?? '') === 'quantity' && ($sortOrder ?? 'asc') === 'asc' ? 'desc' : 'asc' }}')">
                                            Menge
                                            <i class="bi bi-{{ ($sortBy ?? '') === 'quantity' && ($sortOrder ?? 'asc') === 'asc' ? 'sort-numeric-down' : 'sort-numeric-up' }} sort-icon"></i>
                                        </th>
                                        <th style="width: 10%;">Kategori</th>
                                        <th style="width: 8%;" class="sortable-header {{ ($sortBy ?? '') === 'enabled' ? 'active' : '' }}"
                                            onclick="sortTable('enabled', '{{ ($sortBy ?? '') === 'enabled' && ($sortOrder ?? 'asc') === 'asc' ? 'desc' : 'asc' }}')">
                                            Status
                                            <i class="bi bi-{{ ($sortBy ?? '') === 'enabled' && ($sortOrder ?? 'asc') === 'asc' ? 'sort-down' : 'sort-up' }} sort-icon"></i>
                                        </th>
                                        <th style="width: 9%;" class="text-end">Aktionen</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($items as $item)
                                        <tr>
                                            <td>
                                                @if($item->type === 'product')
                                                    <span class="badge bg-primary">Ürün</span>
                                                @else
                                                    <span class="badge bg-info">Hizmet</span>
                                                @endif
                                            </td>
                                            <td><strong>{{ $item->name }}</strong></td>
                                            <td>{{ $item->sku ?? '-' }}</td>
                                            <td>{{ number_format($item->sale_price, 2) }} €</td>
                                            <td>{{ number_format($item->ebay_price, 2) }} €</td>
                                            <td>{{ number_format($item->amazon_price, 2) }} €</td>
                                            <td>
                                                @if($item->type === 'product')
                                                    <span class="badge {{ $item->quantity > 0 ? 'bg-success' : 'bg-danger' }}">
                                                        {{ $item->quantity }}
                                                    </span>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($item->category)
                                                    <span class="badge" style="background-color: {{ $item->category->color }}">
                                                        {{ $item->category->name }}
                                                    </span>
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            <td>
                                                @if($item->enabled)
                                                    <span class="badge bg-success">Aktiviert</span>
                                                @else
                                                    <span class="badge bg-secondary">Deaktiviert</span>
                                                @endif
                                            </td>
                                            <td class="text-end">
                                                <div class="dropdown">
                                                    <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                        <i class="bi bi-three-dots-vertical"></i>
                                                    </button>
                                                    <ul class="dropdown-menu dropdown-menu-end">
                                                        <li>
                                                            <a class="dropdown-item" href="{{ route('items.show', $item) }}">
                                                                <i class="bi bi-eye"></i> Inventar
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a class="dropdown-item" href="{{ route('items.edit', $item) }}">
                                                                <i class="bi bi-pencil"></i> Bearbeiten
                                                            </a>
                                                        </li>
                                                        <li><hr class="dropdown-divider"></li>
                                                        <li>
                                                            <form action="{{ route('items.toggleStatus', $item) }}" method="POST" class="d-inline w-100">
                                                                @csrf
                                                                <button type="submit" class="dropdown-item">
                                                                    <i class="bi bi-{{ $item->enabled ? 'x-circle' : 'check-circle' }}"></i>
                                                                    {{ $item->enabled ? 'Deaktivieren' : 'Aktivieren' }}
                                                                </button>
                                                            </form>
                                                        </li>
                                                        <li>
                                                            <form action="{{ route('items.duplicate', $item) }}" method="POST" class="d-inline w-100">
                                                                @csrf
                                                                <button type="submit" class="dropdown-item">
                                                                    <i class="bi bi-files"></i> Duplizieren
                                                                </button>
                                                            </form>
                                                        </li>
                                                        <li><hr class="dropdown-divider"></li>
                                                        <li>
                                                            <form action="{{ route('items.destroy', $item) }}" method="POST" class="d-inline w-100" onsubmit="return confirm('Bu ürünü silmek istediğinizden emin misiniz?');">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="dropdown-item text-danger">
                                                                    <i class="bi bi-trash"></i> Löschen
                                                                </button>
                                                            </form>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="bi bi-box-seam" style="font-size: 4rem; color: #ccc;"></i>
                            <p class="text-muted mt-3">
                                @if($type === 'product')
                                    Henüz ürün eklenmemiş.
                                @elseif($type === 'service')
                                    Henüz hizmet eklenmemiş.
                                @else
                                    Henüz ürün veya hizmet eklenmemiş.
                                @endif
                            </p>
                            <div>
                                <a href="{{ route('items.create', ['type' => 'product']) }}" class="btn btn-primary me-2">
                                    <i class="bi bi-plus-circle"></i> İlk Ürünü Ekle
                                </a>
                                <a href="{{ route('items.create', ['type' => 'service']) }}" class="btn btn-info text-white">
                                    <i class="bi bi-plus-circle"></i> İlk Hizmeti Ekle
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function sortTable(field, order) {
    const urlParams = new URLSearchParams(window.location.search);
    urlParams.set('sort_by', field);
    urlParams.set('sort_order', order);
    window.location.href = '{{ route("items.index") }}?' + urlParams.toString();
}
</script>
@endsection

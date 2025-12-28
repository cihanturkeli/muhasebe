@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h2>Gider Faturaları</h2>
                <a href="{{ route('bills.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Yeni Gider Faturası
                </a>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Status Filter Tabs -->
    <ul class="nav nav-tabs mb-3">
        <li class="nav-item">
            <a class="nav-link {{ !request('status') || request('status') == 'all' ? 'active' : '' }}"
               href="{{ route('bills.index') }}">
                Tümü ({{ $bills->count() }})
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request('status') == 'draft' ? 'active' : '' }}"
               href="{{ route('bills.index', ['status' => 'draft']) }}">
                Taslak ({{ $bills->where('status', 'draft')->count() }})
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request('status') == 'received' ? 'active' : '' }}"
               href="{{ route('bills.index', ['status' => 'received']) }}">
                Alındı ({{ $bills->where('status', 'received')->count() }})
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request('status') == 'partial' ? 'active' : '' }}"
               href="{{ route('bills.index', ['status' => 'partial']) }}">
                Kısmi Ödendi ({{ $bills->where('status', 'partial')->count() }})
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request('status') == 'paid' ? 'active' : '' }}"
               href="{{ route('bills.index', ['status' => 'paid']) }}">
                Ödendi ({{ $bills->where('status', 'paid')->count() }})
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request('status') == 'cancelled' ? 'active' : '' }}"
               href="{{ route('bills.index', ['status' => 'cancelled']) }}">
                İptal ({{ $bills->where('status', 'cancelled')->count() }})
            </a>
        </li>
    </ul>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Fatura No</th>
                            <th>Tedarikçi</th>
                            <th>Fatura Tarihi</th>
                            <th>Vade Tarihi</th>
                            <th>Tutar</th>
                            <th>Durum</th>
                            <th>Kategori</th>
                            <th class="text-end">İşlemler</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($bills as $bill)
                            <tr class="{{ $bill->isOverdue() ? 'table-danger' : '' }}">
                                <td>
                                    <a href="{{ route('bills.show', $bill) }}">{{ $bill->bill_number }}</a>
                                    @if($bill->isOverdue())
                                        <i class="bi bi-exclamation-triangle text-danger" title="Vadesi Geçmiş"></i>
                                    @endif
                                </td>
                                <td>{{ $bill->contact->name }}</td>
                                <td>{{ $bill->billed_at->format('d.m.Y') }}</td>
                                <td>{{ $bill->due_at->format('d.m.Y') }}</td>
                                <td>{{ number_format($bill->total, 2) }} {{ $bill->currency->code }}</td>
                                <td>
                                    <span class="badge {{ $bill->getStatusBadgeClass() }}">
                                        {{ $bill->getStatusLabel() }}
                                    </span>
                                </td>
                                <td>
                                    @if($bill->category)
                                        <span class="badge" style="background-color: {{ $bill->category->color }}">
                                            {{ $bill->category->name }}
                                        </span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('bills.show', $bill) }}" class="btn btn-info">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('bills.edit', $bill) }}" class="btn btn-warning">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('bills.destroy', $bill) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger"
                                                    onclick="return confirm('Bu gider faturasını silmek istediğinizden emin misiniz?')">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">
                                    Henüz gider faturası bulunmamaktadır.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

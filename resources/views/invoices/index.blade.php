@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h2>Faturalar</h2>
                <div>
                    <a href="{{ route('invoices.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i> Yeni Fatura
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
            <a class="nav-link {{ $status === 'all' ? 'active' : '' }}" href="{{ route('invoices.index', ['status' => 'all']) }}">
                Tümü ({{ $invoices->count() }})
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ $status === 'draft' ? 'active' : '' }}" href="{{ route('invoices.index', ['status' => 'draft']) }}">
                Taslak ({{ $company->invoices()->draft()->count() }})
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ $status === 'sent' ? 'active' : '' }}" href="{{ route('invoices.index', ['status' => 'sent']) }}">
                Gönderildi ({{ $company->invoices()->sent()->count() }})
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ $status === 'paid' ? 'active' : '' }}" href="{{ route('invoices.index', ['status' => 'paid']) }}">
                Ödendi ({{ $company->invoices()->paid()->count() }})
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link text-danger" href="{{ route('invoices.index', ['status' => 'overdue']) }}">
                Vadesi Geçmiş ({{ $company->invoices()->overdue()->count() }})
            </a>
        </li>
    </ul>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    @if($invoices->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Fatura No</th>
                                        <th>Müşteri</th>
                                        <th>Fatura Tarihi</th>
                                        <th>Vade Tarihi</th>
                                        <th>Tutar</th>
                                        <th>Durum</th>
                                        <th class="text-end">İşlemler</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($invoices as $invoice)
                                        <tr class="{{ $invoice->isOverdue() ? 'table-danger' : '' }}">
                                            <td>
                                                <strong>{{ $invoice->invoice_number }}</strong>
                                                @if($invoice->category)
                                                    <br><small class="badge" style="background-color: {{ $invoice->category->color }}">
                                                        {{ $invoice->category->name }}
                                                    </small>
                                                @endif
                                            </td>
                                            <td>
                                                {{ $invoice->contact->name }}
                                                <br><small class="text-muted">{{ $invoice->contact->email ?? '-' }}</small>
                                            </td>
                                            <td>{{ $invoice->invoiced_at->format('d.m.Y') }}</td>
                                            <td>
                                                {{ $invoice->due_at->format('d.m.Y') }}
                                                @if($invoice->isOverdue())
                                                    <br><small class="text-danger">
                                                        <i class="bi bi-exclamation-triangle"></i> Vadesi geçmiş
                                                    </small>
                                                @endif
                                            </td>
                                            <td>
                                                <strong>{{ number_format($invoice->total, 2) }} {{ $invoice->currency->code }}</strong>
                                                <br><small class="text-muted">
                                                    Ara Toplam: {{ number_format($invoice->amount, 2) }}<br>
                                                    Vergi: {{ number_format($invoice->tax_amount, 2) }}
                                                </small>
                                            </td>
                                            <td>
                                                <span class="badge {{ $invoice->getStatusBadgeClass() }}">
                                                    {{ $invoice->getStatusLabel() }}
                                                </span>
                                            </td>
                                            <td class="text-end">
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('invoices.show', $invoice) }}" class="btn btn-sm btn-outline-info" title="Görüntüle">
                                                        <i class="bi bi-eye"></i>
                                                    </a>
                                                    <a href="{{ route('invoices.edit', $invoice) }}" class="btn btn-sm btn-outline-primary" title="Düzenle">
                                                        <i class="bi bi-pencil"></i>
                                                    </a>
                                                    <form action="{{ route('invoices.destroy', $invoice) }}" method="POST" class="d-inline" onsubmit="return confirm('Bu faturayı silmek istediğinizden emin misiniz?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Sil">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="bi bi-receipt" style="font-size: 4rem; color: #ccc;"></i>
                            <p class="text-muted mt-3">
                                Henüz fatura eklenmemiş.
                            </p>
                            <div>
                                <a href="{{ route('invoices.create') }}" class="btn btn-primary">
                                    <i class="bi bi-plus-circle"></i> İlk Faturayı Ekle
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

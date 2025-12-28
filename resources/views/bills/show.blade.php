@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h2>Gider Faturası Detayları</h2>
                <div class="btn-group">
                    <a href="{{ route('bills.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Geri
                    </a>
                    <a href="{{ route('bills.edit', $bill) }}" class="btn btn-primary">
                        <i class="bi bi-pencil"></i> Düzenle
                    </a>
                    <button class="btn btn-success" onclick="window.print()">
                        <i class="bi bi-printer"></i> Yazdır
                    </button>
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

    <div class="card">
        <div class="card-body">
            <!-- Bill Header -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <h3>{{ $bill->contact->name }}</h3>
                    <address>
                        @if($bill->contact->billing_address)
                            {{ $bill->contact->billing_address }}<br>
                        @endif
                        @if($bill->contact->billing_zip_code || $bill->contact->billing_city)
                            {{ $bill->contact->billing_zip_code }} {{ $bill->contact->billing_city }}<br>
                        @endif
                        @if($bill->contact->billing_country)
                            {{ $bill->contact->billing_country }}<br>
                        @endif
                        @if($bill->contact->email)
                            <strong>E-Mail:</strong> {{ $bill->contact->email }}<br>
                        @endif
                        @if($bill->contact->phone)
                            <strong>Telefon:</strong> {{ $bill->contact->phone }}<br>
                        @endif
                        @if($bill->contact->tax_number)
                            <strong>USt-IdNr.:</strong> {{ $bill->contact->tax_number }}
                        @endif
                    </address>
                </div>
                <div class="col-md-6 text-end">
                    <h2>GİDER FATURASI</h2>
                    <p class="mb-1">
                        <strong>Fatura No:</strong> {{ $bill->bill_number }}
                    </p>
                    <p class="mb-1">
                        <strong>Fatura Tarihi:</strong> {{ $bill->billed_at->format('d.m.Y') }}
                    </p>
                    <p class="mb-1">
                        <strong>Vade Tarihi:</strong> {{ $bill->due_at->format('d.m.Y') }}
                    </p>
                    <p class="mb-1">
                        <span class="badge {{ $bill->getStatusBadgeClass() }} fs-6">
                            {{ $bill->getStatusLabel() }}
                        </span>
                    </p>
                    @if($bill->category)
                        <p class="mb-1">
                            <span class="badge" style="background-color: {{ $bill->category->color }}">
                                {{ $bill->category->name }}
                            </span>
                        </p>
                    @endif
                </div>
            </div>

            @if($bill->isOverdue())
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-triangle"></i>
                    <strong>Uyarı:</strong> Bu gider faturasının vadesi geçmiştir!
                </div>
            @endif

            <!-- Bill Items -->
            <div class="table-responsive mb-4">
                <table class="table table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th>Ürün/Hizmet</th>
                            <th class="text-center" style="width: 100px;">Miktar</th>
                            <th class="text-end" style="width: 120px;">Birim Fiyat</th>
                            <th class="text-end" style="width: 100px;">İskonto</th>
                            <th class="text-end" style="width: 100px;">Vergi</th>
                            <th class="text-end" style="width: 120px;">Toplam</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($bill->items as $item)
                            <tr>
                                <td>
                                    <strong>{{ $item->name }}</strong>
                                    @if($item->description)
                                        <br><small class="text-muted">{{ $item->description }}</small>
                                    @endif
                                </td>
                                <td class="text-center">{{ number_format($item->quantity, 2) }}</td>
                                <td class="text-end">{{ number_format($item->price, 2) }} {{ $bill->currency->code }}</td>
                                <td class="text-end">
                                    @if($item->discount_rate > 0)
                                        {{ number_format($item->discount_rate, 2) }}%<br>
                                        <small class="text-muted">(-{{ number_format($item->discount_amount, 2) }} {{ $bill->currency->code }})</small>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="text-end">
                                    @if($item->tax_rate > 0)
                                        {{ number_format($item->tax_rate, 2) }}%<br>
                                        <small class="text-muted">(+{{ number_format($item->tax_amount, 2) }} {{ $bill->currency->code }})</small>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="text-end">
                                    <strong>{{ number_format($item->total, 2) }} {{ $bill->currency->code }}</strong>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Bill Totals -->
            <div class="row">
                <div class="col-md-6">
                    @if($bill->notes)
                        <div class="mb-3">
                            <strong>Notlar:</strong>
                            <p class="mb-0">{{ $bill->notes }}</p>
                        </div>
                    @endif
                </div>
                <div class="col-md-6">
                    <table class="table table-sm">
                        <tr>
                            <td class="text-end"><strong>Ara Toplam:</strong></td>
                            <td class="text-end" style="width: 150px;">
                                {{ number_format($bill->amount, 2) }} {{ $bill->currency->code }}
                            </td>
                        </tr>
                        @if($bill->discount_amount > 0)
                            <tr>
                                <td class="text-end"><strong>İskonto:</strong></td>
                                <td class="text-end text-danger">
                                    -{{ number_format($bill->discount_amount, 2) }} {{ $bill->currency->code }}
                                </td>
                            </tr>
                        @endif
                        <tr>
                            <td class="text-end"><strong>Vergi:</strong></td>
                            <td class="text-end">
                                {{ number_format($bill->tax_amount, 2) }} {{ $bill->currency->code }}
                            </td>
                        </tr>
                        <tr class="table-active">
                            <td class="text-end"><strong>TOPLAM:</strong></td>
                            <td class="text-end">
                                <strong class="fs-5">{{ number_format($bill->total, 2) }} {{ $bill->currency->code }}</strong>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>

            @if($bill->footer)
                <hr>
                <div class="text-center text-muted">
                    <small>{{ $bill->footer }}</small>
                </div>
            @endif
        </div>
    </div>
</div>

<style>
@media print {
    .btn-group, .alert, nav, .navbar {
        display: none !important;
    }
}
</style>
@endsection

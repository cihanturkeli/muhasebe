@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h2>Para Birimleri</h2>
                <a href="{{ route('currencies.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Yeni Para Birimi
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

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    @if($currencies->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Kod</th>
                                        <th>Para Birimi</th>
                                        <th>Sembol</th>
                                        <th>Kur</th>
                                        <th>Hassasiyet</th>
                                        <th>Format</th>
                                        <th>Durum</th>
                                        <th class="text-end">İşlemler</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($currencies as $currency)
                                        <tr>
                                            <td><strong>{{ $currency->code }}</strong></td>
                                            <td>{{ $currency->name }}</td>
                                            <td>
                                                <span class="badge bg-primary">{{ $currency->symbol }}</span>
                                            </td>
                                            <td>{{ number_format($currency->rate, 8) }}</td>
                                            <td>{{ $currency->precision }} ondalık</td>
                                            <td>
                                                <span class="text-muted">
                                                    @if($currency->symbol_first)
                                                        {{ $currency->symbol }}1{{ $currency->decimal_mark }}000{{ $currency->thousands_separator }}00
                                                    @else
                                                        1{{ $currency->decimal_mark }}000{{ $currency->thousands_separator }}00{{ $currency->symbol }}
                                                    @endif
                                                </span>
                                            </td>
                                            <td>
                                                @if($currency->enabled)
                                                    <span class="badge bg-success">Aktif</span>
                                                @else
                                                    <span class="badge bg-secondary">Pasif</span>
                                                @endif
                                            </td>
                                            <td class="text-end">
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('currencies.edit', $currency) }}" class="btn btn-sm btn-outline-primary">
                                                        <i class="bi bi-pencil"></i> Düzenle
                                                    </a>
                                                    <form action="{{ route('currencies.destroy', $currency) }}" method="POST" class="d-inline" onsubmit="return confirm('Bu para birimini silmek istediğinizden emin misiniz?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                                            <i class="bi bi-trash"></i> Sil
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
                            <i class="bi bi-currency-exchange" style="font-size: 4rem; color: #ccc;"></i>
                            <p class="text-muted mt-3">Henüz para birimi eklenmemiş.</p>
                            <a href="{{ route('currencies.create') }}" class="btn btn-primary">
                                <i class="bi bi-plus-circle"></i> İlk Para Birimini Oluştur
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

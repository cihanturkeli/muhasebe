@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h2>Vergiler</h2>
                <a href="{{ route('taxes.create') }}" class="btn btn-success">
                    <i class="bi bi-plus-circle"></i> Yeni Vergi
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
                    @if($taxes->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Vergi Adı</th>
                                        <th>Oran (%)</th>
                                        <th>Tip</th>
                                        <th>Durum</th>
                                        <th class="text-end">İşlemler</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($taxes as $tax)
                                        <tr>
                                            <td><strong>{{ $tax->name }}</strong></td>
                                            <td>
                                                <span class="badge bg-success fs-6">{{ number_format($tax->rate, 2) }}%</span>
                                            </td>
                                            <td>
                                                @if($tax->type === 'normal')
                                                    <span class="badge bg-primary">Normal</span>
                                                @elseif($tax->type === 'compound')
                                                    <span class="badge bg-warning text-dark">Bileşik</span>
                                                @elseif($tax->type === 'fixed')
                                                    <span class="badge bg-info">Sabit</span>
                                                @elseif($tax->type === 'inclusive')
                                                    <span class="badge bg-secondary">Dahil</span>
                                                @elseif($tax->type === 'withholding')
                                                    <span class="badge bg-danger">Stopaj</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($tax->enabled)
                                                    <span class="badge bg-success">Aktif</span>
                                                @else
                                                    <span class="badge bg-secondary">Pasif</span>
                                                @endif
                                            </td>
                                            <td class="text-end">
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('taxes.edit', $tax) }}" class="btn btn-sm btn-outline-primary">
                                                        <i class="bi bi-pencil"></i> Düzenle
                                                    </a>
                                                    <form action="{{ route('taxes.destroy', $tax) }}" method="POST" class="d-inline" onsubmit="return confirm('Bu vergiyi silmek istediğinizden emin misiniz?');">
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
                            <i class="bi bi-percent" style="font-size: 4rem; color: #ccc;"></i>
                            <p class="text-muted mt-3">Henüz vergi eklenmemiş.</p>
                            <a href="{{ route('taxes.create') }}" class="btn btn-success">
                                <i class="bi bi-plus-circle"></i> İlk Vergiyi Oluştur
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

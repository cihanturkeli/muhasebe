@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h2>Yeni Vergi Oluştur</h2>
                <a href="{{ route('taxes.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Geri Dön
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('taxes.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="name" class="form-label">Vergi Adı <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" placeholder="KDV, ÖTV vb." required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="rate" class="form-label">Vergi Oranı (%) <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" class="form-control @error('rate') is-invalid @enderror" id="rate" name="rate" value="{{ old('rate', '19.00') }}" min="0" max="100" required>
                                @error('rate')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="form-text text-muted">0 ile 100 arasında bir değer girin</small>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="type" class="form-label">Vergi Tipi <span class="text-danger">*</span></label>
                                <select class="form-select @error('type') is-invalid @enderror" id="type" name="type" required>
                                    <option value="">Seçiniz...</option>
                                    <option value="normal" {{ old('type', 'normal') === 'normal' ? 'selected' : '' }}>Normal</option>
                                    <option value="compound" {{ old('type') === 'compound' ? 'selected' : '' }}>Bileşik</option>
                                    <option value="fixed" {{ old('type') === 'fixed' ? 'selected' : '' }}>Sabit</option>
                                    <option value="inclusive" {{ old('type') === 'inclusive' ? 'selected' : '' }}>Dahil</option>
                                    <option value="withholding" {{ old('type') === 'withholding' ? 'selected' : '' }}>Stopaj</option>
                                </select>
                                @error('type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="enabled" name="enabled" value="1" {{ old('enabled', true) ? 'checked' : '' }}>
                            <label class="form-check-label" for="enabled">
                                Aktif
                            </label>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="{{ route('taxes.index') }}" class="btn btn-secondary">İptal</a>
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-save"></i> Kaydet
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Vergi Tipleri</h5>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <span class="badge bg-primary">Normal</span> - Standart vergi hesaplama
                        </li>
                        <li class="mb-2">
                            <span class="badge bg-warning text-dark">Bileşik</span> - Vergi üzerine vergi
                        </li>
                        <li class="mb-2">
                            <span class="badge bg-info">Sabit</span> - Sabit tutar vergi
                        </li>
                        <li class="mb-2">
                            <span class="badge bg-secondary">Dahil</span> - Fiyata dahil vergi
                        </li>
                        <li class="mb-2">
                            <span class="badge bg-danger">Stopaj</span> - Gelir vergisi stopajı
                        </li>
                    </ul>
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-header">
                    <h5 class="mb-0">Örnek Vergiler</h5>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled">
                        <li class="mb-1"><strong>KDV %20</strong> - Normal</li>
                        <li class="mb-1"><strong>KDV %10</strong> - Normal</li>
                        <li class="mb-1"><strong>KDV %1</strong> - Normal</li>
                        <li class="mb-1"><strong>Stopaj %20</strong> - Stopaj</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

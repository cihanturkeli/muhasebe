@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h2>Vergi Düzenle: {{ $tax->name }}</h2>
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
                    <form action="{{ route('taxes.update', $tax) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="name" class="form-label">Vergi Adı <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $tax->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="rate" class="form-label">Vergi Oranı (%) <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" class="form-control @error('rate') is-invalid @enderror" id="rate" name="rate" value="{{ old('rate', $tax->rate) }}" min="0" max="100" required>
                                @error('rate')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="type" class="form-label">Vergi Tipi <span class="text-danger">*</span></label>
                                <select class="form-select @error('type') is-invalid @enderror" id="type" name="type" required>
                                    <option value="">Seçiniz...</option>
                                    <option value="normal" {{ old('type', $tax->type) === 'normal' ? 'selected' : '' }}>Normal</option>
                                    <option value="compound" {{ old('type', $tax->type) === 'compound' ? 'selected' : '' }}>Bileşik</option>
                                    <option value="fixed" {{ old('type', $tax->type) === 'fixed' ? 'selected' : '' }}>Sabit</option>
                                    <option value="inclusive" {{ old('type', $tax->type) === 'inclusive' ? 'selected' : '' }}>Dahil</option>
                                    <option value="withholding" {{ old('type', $tax->type) === 'withholding' ? 'selected' : '' }}>Stopaj</option>
                                </select>
                                @error('type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="enabled" name="enabled" value="1" {{ old('enabled', $tax->enabled) ? 'checked' : '' }}>
                            <label class="form-check-label" for="enabled">
                                Aktif
                            </label>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="{{ route('taxes.index') }}" class="btn btn-secondary">İptal</a>
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-save"></i> Güncelle
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Vergi Bilgileri</h5>
                </div>
                <div class="card-body">
                    <p><strong>Oluşturulma:</strong><br>{{ $tax->created_at->format('d.m.Y H:i') }}</p>
                    <p><strong>Son Güncelleme:</strong><br>{{ $tax->updated_at->format('d.m.Y H:i') }}</p>
                    <hr>
                    <p><strong>Mevcut Oran:</strong><br>
                        <span class="badge bg-success fs-5">{{ number_format($tax->rate, 2) }}%</span>
                    </p>
                    <p><strong>Örnek Hesaplama:</strong><br>
                        100,00 € + {{ number_format($tax->rate, 2) }}% = {{ number_format(100 * (1 + $tax->rate / 100), 2) }} €
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

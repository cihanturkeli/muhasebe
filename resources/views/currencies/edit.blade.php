@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h2>Para Birimi Düzenle: {{ $currency->name }}</h2>
                <a href="{{ route('currencies.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Geri Dön
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('currencies.update', $currency) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-8 mb-3">
                                <label for="name" class="form-label">Para Birimi Adı <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $currency->name) }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="code" class="form-label">Kod <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('code') is-invalid @enderror" id="code" name="code" value="{{ old('code', $currency->code) }}" maxlength="3" required>
                                @error('code')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="symbol" class="form-label">Sembol <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('symbol') is-invalid @enderror" id="symbol" name="symbol" value="{{ old('symbol', $currency->symbol) }}" required>
                                @error('symbol')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="rate" class="form-label">Kur <span class="text-danger">*</span></label>
                                <input type="number" step="0.00000001" class="form-control @error('rate') is-invalid @enderror" id="rate" name="rate" value="{{ old('rate', $currency->rate) }}" required>
                                @error('rate')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="precision" class="form-label">Hassasiyet <span class="text-danger">*</span></label>
                                <select class="form-select @error('precision') is-invalid @enderror" id="precision" name="precision" required>
                                    <option value="0" {{ old('precision', $currency->precision) == '0' ? 'selected' : '' }}>0 (Tam sayı)</option>
                                    <option value="1" {{ old('precision', $currency->precision) == '1' ? 'selected' : '' }}>1 ondalık</option>
                                    <option value="2" {{ old('precision', $currency->precision) == '2' ? 'selected' : '' }}>2 ondalık</option>
                                    <option value="3" {{ old('precision', $currency->precision) == '3' ? 'selected' : '' }}>3 ondalık</option>
                                    <option value="4" {{ old('precision', $currency->precision) == '4' ? 'selected' : '' }}>4 ondalık</option>
                                </select>
                                @error('precision')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="decimal_mark" class="form-label">Ondalık Ayırıcı <span class="text-danger">*</span></label>
                                <select class="form-select @error('decimal_mark') is-invalid @enderror" id="decimal_mark" name="decimal_mark" required>
                                    <option value="." {{ old('decimal_mark', $currency->decimal_mark) === '.' ? 'selected' : '' }}>Nokta (.)</option>
                                    <option value="," {{ old('decimal_mark', $currency->decimal_mark) === ',' ? 'selected' : '' }}>Virgül (,)</option>
                                </select>
                                @error('decimal_mark')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="thousands_separator" class="form-label">Binlik Ayırıcı <span class="text-danger">*</span></label>
                                <select class="form-select @error('thousands_separator') is-invalid @enderror" id="thousands_separator" name="thousands_separator" required>
                                    <option value="," {{ old('thousands_separator', $currency->thousands_separator) === ',' ? 'selected' : '' }}>Virgül (,)</option>
                                    <option value="." {{ old('thousands_separator', $currency->thousands_separator) === '.' ? 'selected' : '' }}>Nokta (.)</option>
                                    <option value=" " {{ old('thousands_separator', $currency->thousands_separator) === ' ' ? 'selected' : '' }}>Boşluk ( )</option>
                                    <option value="" {{ old('thousands_separator', $currency->thousands_separator) === '' ? 'selected' : '' }}>Yok</option>
                                </select>
                                @error('thousands_separator')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="symbol_first" name="symbol_first" value="1" {{ old('symbol_first', $currency->symbol_first) ? 'checked' : '' }}>
                            <label class="form-check-label" for="symbol_first">
                                Sembolü önce göster
                            </label>
                        </div>

                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="enabled" name="enabled" value="1" {{ old('enabled', $currency->enabled) ? 'checked' : '' }}>
                            <label class="form-check-label" for="enabled">
                                Aktif
                            </label>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="{{ route('currencies.index') }}" class="btn btn-secondary">İptal</a>
                            <button type="submit" class="btn btn-primary">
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
                    <h5 class="mb-0">Para Birimi Bilgileri</h5>
                </div>
                <div class="card-body">
                    <p><strong>Oluşturulma:</strong><br>{{ $currency->created_at->format('d.m.Y H:i') }}</p>
                    <p><strong>Son Güncelleme:</strong><br>{{ $currency->updated_at->format('d.m.Y H:i') }}</p>
                    <hr>
                    <p><strong>Örnek Format:</strong><br>
                        <span class="text-primary">
                            @if($currency->symbol_first)
                                {{ $currency->symbol }}1{{ $currency->decimal_mark }}234{{ $currency->thousands_separator }}56
                            @else
                                1{{ $currency->decimal_mark }}234{{ $currency->thousands_separator }}56{{ $currency->symbol }}
                            @endif
                        </span>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

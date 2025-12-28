@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h2>Kategoriler</h2>
                <a href="{{ route('categories.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Yeni Kategori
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
                    @if($categories->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Renk</th>
                                        <th>Kategori Adı</th>
                                        <th>Tip</th>
                                        <th>Alt Kategoriler</th>
                                        <th>Durum</th>
                                        <th class="text-end">İşlemler</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($categories as $category)
                                        <tr>
                                            <td>
                                                <span style="display:inline-block;width:30px;height:30px;background:{{ $category->color }};border-radius:5px;"></span>
                                            </td>
                                            <td>
                                                <strong>{{ $category->name }}</strong>
                                            </td>
                                            <td>
                                                @if($category->type === 'income')
                                                    <span class="badge bg-success">Gelir</span>
                                                @elseif($category->type === 'expense')
                                                    <span class="badge bg-danger">Gider</span>
                                                @elseif($category->type === 'item')
                                                    <span class="badge bg-info">Ürün</span>
                                                @else
                                                    <span class="badge bg-secondary">Diğer</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($category->children->count() > 0)
                                                    <span class="badge bg-primary">{{ $category->children->count() }} alt kategori</span>
                                                    <div class="mt-2">
                                                        @foreach($category->children as $child)
                                                            <span class="badge bg-light text-dark me-1">{{ $child->name }}</span>
                                                        @endforeach
                                                    </div>
                                                @else
                                                    <span class="text-muted">Yok</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($category->enabled)
                                                    <span class="badge bg-success">Aktif</span>
                                                @else
                                                    <span class="badge bg-secondary">Pasif</span>
                                                @endif
                                            </td>
                                            <td class="text-end">
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('categories.edit', $category) }}" class="btn btn-sm btn-outline-primary">
                                                        <i class="bi bi-pencil"></i> Düzenle
                                                    </a>
                                                    <form action="{{ route('categories.destroy', $category) }}" method="POST" class="d-inline" onsubmit="return confirm('Bu kategoriyi silmek istediğinizden emin misiniz?');">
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
                            <i class="bi bi-folder" style="font-size: 4rem; color: #ccc;"></i>
                            <p class="text-muted mt-3">Henüz kategori eklenmemiş.</p>
                            <a href="{{ route('categories.create') }}" class="btn btn-primary">
                                <i class="bi bi-plus-circle"></i> İlk Kategoriyi Oluştur
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

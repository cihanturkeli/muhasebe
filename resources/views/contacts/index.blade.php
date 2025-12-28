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
</style>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h2>
                    @if($type === 'customer')
                        Müşteriler
                    @elseif($type === 'vendor')
                        Tedarikçiler
                    @else
                        Tüm Kişiler
                    @endif
                </h2>
                <div>
                    <a href="{{ route('contacts.create', ['type' => 'customer']) }}" class="btn btn-primary me-2">
                        <i class="bi bi-plus-circle"></i> Yeni Müşteri
                    </a>
                    <a href="{{ route('contacts.create', ['type' => 'vendor']) }}" class="btn btn-success">
                        <i class="bi bi-plus-circle"></i> Yeni Tedarikçi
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
            <a class="nav-link {{ $type === 'all' ? 'active' : '' }}" href="{{ route('contacts.index', ['type' => 'all']) }}">
                Tümü ({{ $contacts->count() }})
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ $type === 'customer' ? 'active' : '' }}" href="{{ route('contacts.index', ['type' => 'customer']) }}">
                Müşteriler ({{ $company->contacts()->customers()->count() }})
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ $type === 'vendor' ? 'active' : '' }}" href="{{ route('contacts.index', ['type' => 'vendor']) }}">
                Tedarikçiler ({{ $company->contacts()->vendors()->count() }})
            </a>
        </li>
    </ul>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    @if($contacts->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Tip</th>
                                        <th>İsim</th>
                                        <th>Email</th>
                                        <th>Telefon</th>
                                        <th>Vergi No</th>
                                        <th>Para Birimi</th>
                                        <th>Durum</th>
                                        <th class="text-end">İşlemler</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($contacts as $contact)
                                        <tr>
                                            <td>
                                                @if($contact->type === 'customer')
                                                    <span class="badge bg-primary">Müşteri</span>
                                                @else
                                                    <span class="badge bg-success">Tedarikçi</span>
                                                @endif
                                            </td>
                                            <td><strong>{{ $contact->name }}</strong></td>
                                            <td>{{ $contact->email ?? '-' }}</td>
                                            <td>{{ $contact->phone ?? '-' }}</td>
                                            <td>{{ $contact->tax_number ?? '-' }}</td>
                                            <td>
                                                @if($contact->currency)
                                                    <span class="badge bg-secondary">{{ $contact->currency->code }}</span>
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            <td>
                                                @if($contact->enabled)
                                                    <span class="badge bg-success">Aktif</span>
                                                @else
                                                    <span class="badge bg-secondary">Pasif</span>
                                                @endif
                                            </td>
                                            <td class="text-end">
                                                <div class="dropdown">
                                                    <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                        <i class="bi bi-three-dots-vertical"></i>
                                                    </button>
                                                    <ul class="dropdown-menu dropdown-menu-end">
                                                        <li>
                                                            <a class="dropdown-item" href="#">
                                                                <i class="bi bi-eye"></i> Anzeigen
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a class="dropdown-item" href="{{ route('contacts.edit', $contact) }}">
                                                                <i class="bi bi-pencil"></i> Bearbeiten
                                                            </a>
                                                        </li>
                                                        <li><hr class="dropdown-divider"></li>
                                                        <li>
                                                            <a class="dropdown-item" href="#">
                                                                <i class="bi bi-{{ $contact->enabled ? 'x-circle' : 'check-circle' }}"></i>
                                                                {{ $contact->enabled ? 'Deaktivieren' : 'Aktivieren' }}
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a class="dropdown-item" href="#">
                                                                <i class="bi bi-files"></i> Duplizieren
                                                            </a>
                                                        </li>
                                                        <li><hr class="dropdown-divider"></li>
                                                        <li>
                                                            <form action="{{ route('contacts.destroy', $contact) }}" method="POST" class="d-inline w-100" onsubmit="return confirm('Bu kişiyi silmek istediğinizden emin misiniz?');">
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
                            <i class="bi bi-people" style="font-size: 4rem; color: #ccc;"></i>
                            <p class="text-muted mt-3">
                                @if($type === 'customer')
                                    Henüz müşteri eklenmemiş.
                                @elseif($type === 'vendor')
                                    Henüz tedarikçi eklenmemiş.
                                @else
                                    Henüz kişi eklenmemiş.
                                @endif
                            </p>
                            <div>
                                <a href="{{ route('contacts.create', ['type' => 'customer']) }}" class="btn btn-primary me-2">
                                    <i class="bi bi-plus-circle"></i> İlk Müşteriyi Ekle
                                </a>
                                <a href="{{ route('contacts.create', ['type' => 'vendor']) }}" class="btn btn-success">
                                    <i class="bi bi-plus-circle"></i> İlk Tedarikçiyi Ekle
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

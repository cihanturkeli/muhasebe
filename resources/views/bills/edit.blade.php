@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h2>Gider Faturası Düzenle</h2>
                <a href="{{ route('bills.show', $bill) }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Geri
                </a>
            </div>
        </div>
    </div>

    <form action="{{ route('bills.update', $bill) }}" method="POST" id="billForm">
        @csrf
        @method('PUT')

        <div class="row">
            <!-- Left Column -->
            <div class="col-md-6">
                <div class="card mb-3">
                    <div class="card-header">
                        <h5 class="mb-0">Fatura Bilgileri</h5>
                    </div>
                    <div class="card-body">
                        <!-- Vendor -->
                        <div class="mb-3">
                            <label for="contact_id" class="form-label">Tedarikçi <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <select class="form-select @error('contact_id') is-invalid @enderror"
                                        id="contact_id" name="contact_id" required>
                                    <option value="">- Tedarikçi Seçin -</option>
                                    @foreach($vendors as $vendor)
                                        <option value="{{ $vendor->id }}" {{ old('contact_id', $bill->contact_id) == $vendor->id ? 'selected' : '' }}>
                                            {{ $vendor->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <button type="button" class="btn btn-outline-primary" id="addVendorBtn" title="Yeni Tedarikçi Ekle">
                                    <i class="bi bi-plus-circle"></i>
                                </button>
                                <button type="button" class="btn btn-outline-secondary" id="editVendorBtn" style="display:{{ $bill->contact_id ? 'inline-block' : 'none' }};" title="Tedarikçiyi Düzenle">
                                    <i class="bi bi-pencil"></i>
                                </button>
                            </div>
                            @error('contact_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Dates -->
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="billed_at" class="form-label">Fatura Tarihi <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('billed_at') is-invalid @enderror"
                                       id="billed_at" name="billed_at"
                                       value="{{ old('billed_at', $bill->billed_at->format('Y-m-d')) }}" required>
                                @error('billed_at')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="due_at" class="form-label">Vade Tarihi <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('due_at') is-invalid @enderror"
                                       id="due_at" name="due_at"
                                       value="{{ old('due_at', $bill->due_at->format('Y-m-d')) }}" required>
                                @error('due_at')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Status -->
                        <div class="mb-3">
                            <label for="status" class="form-label">Durum <span class="text-danger">*</span></label>
                            <select class="form-select @error('status') is-invalid @enderror"
                                    id="status" name="status" required>
                                <option value="draft" {{ old('status', $bill->status) == 'draft' ? 'selected' : '' }}>Taslak</option>
                                <option value="received" {{ old('status', $bill->status) == 'received' ? 'selected' : '' }}>Alındı</option>
                                <option value="partial" {{ old('status', $bill->status) == 'partial' ? 'selected' : '' }}>Kısmi Ödendi</option>
                                <option value="paid" {{ old('status', $bill->status) == 'paid' ? 'selected' : '' }}>Ödendi</option>
                                <option value="cancelled" {{ old('status', $bill->status) == 'cancelled' ? 'selected' : '' }}>İptal</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column -->
            <div class="col-md-6">
                <div class="card mb-3">
                    <div class="card-header">
                        <h5 class="mb-0">Ek Bilgiler</h5>
                    </div>
                    <div class="card-body">
                        <!-- Currency -->
                        <div class="mb-3">
                            <label for="currency_id" class="form-label">Para Birimi <span class="text-danger">*</span></label>
                            <select class="form-select @error('currency_id') is-invalid @enderror"
                                    id="currency_id" name="currency_id" required>
                                <option value="">- Para Birimi Seçin -</option>
                                @foreach($currencies as $currency)
                                    <option value="{{ $currency->id }}" {{ old('currency_id', $bill->currency_id) == $currency->id ? 'selected' : '' }}>
                                        {{ $currency->code }} - {{ $currency->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('currency_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Category -->
                        <div class="mb-3">
                            <label for="category_id" class="form-label">Gider Kategorisi</label>
                            <div class="input-group">
                                <select class="form-select @error('category_id') is-invalid @enderror"
                                        id="category_id" name="category_id">
                                    <option value="">- Kategori Seçin -</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ old('category_id', $bill->category_id) == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <button type="button" class="btn btn-outline-primary" id="addCategoryBtn" title="Yeni Kategori Ekle">
                                    <i class="bi bi-plus-circle"></i>
                                </button>
                            </div>
                            @error('category_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Wiederkehrend (Recurring) -->
                        <div class="mb-3">
                            <label for="recurring_type" class="form-label">Wiederkehrend</label>
                            <select class="form-select" id="recurring_type" name="recurring_type">
                                <option value="" {{ old('recurring_type', $bill->recurring_type) == '' ? 'selected' : '' }}>Nein</option>
                                <option value="Täglich" {{ old('recurring_type', $bill->recurring_type) == 'Täglich' ? 'selected' : '' }}>Täglich</option>
                                <option value="Wöchentlich" {{ old('recurring_type', $bill->recurring_type) == 'Wöchentlich' ? 'selected' : '' }}>Wöchentlich</option>
                                <option value="Monatlich" {{ old('recurring_type', $bill->recurring_type) == 'Monatlich' ? 'selected' : '' }}>Monatlich</option>
                                <option value="Jährlich" {{ old('recurring_type', $bill->recurring_type) == 'Jährlich' ? 'selected' : '' }}>Jährlich</option>
                                <option value="Benutzerdefiniert" {{ old('recurring_type', $bill->recurring_type) == 'Benutzerdefiniert' ? 'selected' : '' }}>Benutzerdefiniert</option>
                            </select>
                        </div>

                        <!-- Custom Recurring Options -->
                        <div id="customRecurringOptions" style="display:{{ old('recurring_type', $bill->recurring_type) == 'Benutzerdefiniert' ? 'block' : 'none' }};">
                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <label for="recurring_interval" class="form-label">Jeden</label>
                                    <input type="number" class="form-control" id="recurring_interval" name="recurring_interval" value="{{ old('recurring_interval', $bill->recurring_interval ?? 1) }}" min="1">
                                </div>
                                <div class="col-md-4">
                                    <label for="recurring_period" class="form-label">Zeitraum</label>
                                    <select class="form-select" id="recurring_period" name="recurring_period">
                                        <option value="Tag(e)" {{ old('recurring_period', $bill->recurring_period) == 'Tag(e)' ? 'selected' : '' }}>Tag(e)</option>
                                        <option value="Woche(n)" {{ old('recurring_period', $bill->recurring_period) == 'Woche(n)' ? 'selected' : '' }}>Woche(n)</option>
                                        <option value="Monat(e)" {{ old('recurring_period', $bill->recurring_period) == 'Monat(e)' || !$bill->recurring_period ? 'selected' : '' }}>Monat(e)</option>
                                        <option value="Jahr(e)" {{ old('recurring_period', $bill->recurring_period) == 'Jahr(e)' ? 'selected' : '' }}>Jahr(e)</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label for="recurring_count" class="form-label">mal</label>
                                    <input type="number" class="form-control" id="recurring_count" name="recurring_count" value="{{ old('recurring_count', $bill->recurring_count ?? 0) }}" min="0" placeholder="0 = unbegrenzt">
                                </div>
                            </div>
                        </div>

                        <!-- Anhang (Attachment) -->
                        <div class="mb-3">
                            <label for="attachment" class="form-label">Anhang</label>
                            @if($bill->attachment)
                                <div class="mb-2">
                                    <a href="{{ asset('storage/' . $bill->attachment) }}" target="_blank" class="btn btn-sm btn-outline-info">
                                        <i class="bi bi-file-earmark"></i> Aktuelle Datei anzeigen
                                    </a>
                                </div>
                            @endif
                            <input type="file" class="form-control" id="attachment" name="attachment" accept=".pdf,.jpg,.jpeg,.png">
                            <small class="text-muted">PDF, JPG, PNG (max 5MB)</small>
                        </div>

                        <!-- Bill Number (read-only) -->
                        <div class="mb-3">
                            <label for="bill_number" class="form-label">Fatura No</label>
                            <input type="text" class="form-control" id="bill_number" value="{{ $bill->bill_number }}" readonly>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bill Items -->
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Fatura Kalemleri</h5>
                <button type="button" class="btn btn-sm btn-primary" id="addItemBtn">
                    <i class="bi bi-plus-circle"></i> Kalem Ekle
                </button>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="itemsTable">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 5%;">Aktionen</th>
                                <th style="width: 22%;">Ürün/Hizmet</th>
                                <th style="width: 18%;">Açıklama</th>
                                <th style="width: 10%;">Miktar</th>
                                <th style="width: 12%;">Birim Fiyat</th>
                                <th style="width: 10%;">Vergi %</th>
                                <th style="width: 10%;">İskonto %</th>
                                <th style="width: 10%;">Toplam</th>
                            </tr>
                        </thead>
                        <tbody id="itemsBody">
                            <!-- Items will be added here dynamically -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Totals and Notes -->
        <div class="row">
            <div class="col-md-6">
                <div class="card mb-3">
                    <div class="card-header">
                        <h5 class="mb-0">Notlar</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="notes" class="form-label">Fatura Notu</label>
                            <textarea class="form-control" id="notes" name="notes" rows="3">{{ old('notes', $bill->notes) }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label for="footer" class="form-label">Alt Bilgi</label>
                            <textarea class="form-control" id="footer" name="footer" rows="2">{{ old('footer', $bill->footer) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card mb-3">
                    <div class="card-header">
                        <h5 class="mb-0">Toplam</h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-sm">
                            <tr>
                                <td><strong>Ara Toplam:</strong></td>
                                <td class="text-end" id="subtotalDisplay">0.00 €</td>
                            </tr>
                            <tr>
                                <td><strong>İskonto:</strong></td>
                                <td class="text-end text-danger" id="discountDisplay">0.00 €</td>
                            </tr>
                            <tr>
                                <td><strong>Vergi:</strong></td>
                                <td class="text-end" id="taxDisplay">0.00 €</td>
                            </tr>
                            <tr class="table-active">
                                <td><strong class="fs-5">TOPLAM:</strong></td>
                                <td class="text-end"><strong class="fs-5" id="totalDisplay">0.00 €</strong></td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="d-flex justify-content-start gap-2 mb-4">
            <button type="submit" class="btn btn-success">
                <i class="bi bi-save"></i> Güncelle
            </button>
            <a href="{{ route('bills.show', $bill) }}" class="btn btn-secondary">
                İptal
            </a>
        </div>
    </form>
</div>

<script>
// Items data from backend
const items = @json($items);
const taxes = @json($taxes);
const existingItems = @json($bill->items);

let itemCounter = 0;

// Load existing items on page load
document.addEventListener('DOMContentLoaded', function() {
    if (existingItems && existingItems.length > 0) {
        existingItems.forEach(item => {
            addItem(item);
        });
    } else {
        addItem();
    }
});

// Add item button
document.getElementById('addItemBtn').addEventListener('click', function() {
    addItem();
});

function addItem(existingItem = null) {
    const tbody = document.getElementById('itemsBody');
    const row = document.createElement('tr');
    row.id = `item-row-${itemCounter}`;

    const selectedItemId = existingItem ? existingItem.item_id || '' : '';
    const itemName = existingItem ? existingItem.name : '';
    const itemDescription = existingItem ? existingItem.description || '' : '';
    const quantity = existingItem ? existingItem.quantity : 1;
    const price = existingItem ? existingItem.price : 0;
    const taxId = existingItem ? existingItem.tax_id || '' : '';
    const taxRate = existingItem ? existingItem.tax_rate : 0;
    const discountRate = existingItem ? existingItem.discount_rate : 0;

    row.innerHTML = `
        <td class="text-center">
            <button type="button" class="btn btn-sm btn-danger remove-item d-block mb-1" data-index="${itemCounter}" title="Zeile löschen">
                <i class="bi bi-trash"></i>
            </button>
            <button type="button" class="btn btn-sm btn-primary add-item-below" data-index="${itemCounter}" title="Zeile hinzufügen">
                <i class="bi bi-plus"></i>
            </button>
        </td>
        <td>
            <select class="form-select form-select-sm item-select" name="items[${itemCounter}][item_id]" data-index="${itemCounter}">
                <option value="">- Seçin -</option>
                ${items.map(item => `<option value="${item.id}" data-price="${item.purchase_price}" data-tax="${item.tax ? item.tax.rate : 0}" ${item.id == selectedItemId ? 'selected' : ''}>${item.name}</option>`).join('')}
            </select>
            <input type="text" class="form-control form-control-sm mt-1" name="items[${itemCounter}][name]" placeholder="Ürün/Hizmet Adı" value="${itemName}" required>
        </td>
        <td>
            <textarea class="form-control form-control-sm" name="items[${itemCounter}][description]" rows="2">${itemDescription}</textarea>
        </td>
        <td>
            <input type="number" step="0.01" class="form-control form-control-sm item-quantity" name="items[${itemCounter}][quantity]" value="${quantity}" min="0" required data-index="${itemCounter}">
        </td>
        <td>
            <input type="number" step="0.01" class="form-control form-control-sm item-price" name="items[${itemCounter}][price]" value="${price}" min="0" required data-index="${itemCounter}">
        </td>
        <td>
            <div class="input-group input-group-sm">
                <select class="form-select form-select-sm item-tax" name="items[${itemCounter}][tax_id]" data-index="${itemCounter}">
                    <option value="" data-rate="0" ${!taxId ? 'selected' : ''}>Wählen...</option>
                    ${taxes.map(tax => `<option value="${tax.id}" data-rate="${tax.rate}" ${tax.id == taxId ? 'selected' : ''}>${tax.rate}%</option>`).join('')}
                </select>
                <button type="button" class="btn btn-outline-secondary clear-tax" data-index="${itemCounter}" title="Steuer löschen">
                    <i class="bi bi-x"></i>
                </button>
            </div>
            <input type="hidden" name="items[${itemCounter}][tax_rate]" class="item-tax-rate" value="${taxRate}">
        </td>
        <td>
            <input type="number" step="0.01" class="form-control form-control-sm item-discount" name="items[${itemCounter}][discount_rate]" value="${discountRate}" min="0" max="100" data-index="${itemCounter}">
        </td>
        <td>
            <input type="text" class="form-control form-control-sm item-total" readonly value="0.00">
        </td>
    `;

    tbody.appendChild(row);

    // Add event listeners
    attachItemListeners(itemCounter);

    // Calculate total for this item
    calculateItemTotal(itemCounter);

    itemCounter++;
}

function attachItemListeners(index) {
    // Item select
    document.querySelector(`.item-select[data-index="${index}"]`)?.addEventListener('change', function() {
        const option = this.options[this.selectedIndex];
        const nameInput = this.closest('tr').querySelector(`input[name="items[${index}][name]"]`);
        const priceInput = document.querySelector(`.item-price[data-index="${index}"]`);
        const taxSelect = document.querySelector(`.item-tax[data-index="${index}"]`);

        if (option.value) {
            nameInput.value = option.text;
            priceInput.value = parseFloat(option.dataset.price || 0).toFixed(2);

            // Set tax if available
            const taxRate = parseFloat(option.dataset.tax || 0);
            if (taxRate > 0) {
                for (let opt of taxSelect.options) {
                    if (parseFloat(opt.dataset.rate) === taxRate) {
                        taxSelect.value = opt.value;
                        break;
                    }
                }
            }
        }
        calculateItemTotal(index);
    });

    // Quantity, price, discount change
    document.querySelector(`.item-quantity[data-index="${index}"]`)?.addEventListener('input', () => calculateItemTotal(index));
    document.querySelector(`.item-price[data-index="${index}"]`)?.addEventListener('input', () => calculateItemTotal(index));
    document.querySelector(`.item-discount[data-index="${index}"]`)?.addEventListener('input', () => calculateItemTotal(index));

    // Tax change
    document.querySelector(`.item-tax[data-index="${index}"]`)?.addEventListener('change', function() {
        const option = this.options[this.selectedIndex];
        const taxRateInput = this.closest('tr').querySelector('.item-tax-rate');
        taxRateInput.value = option.dataset.rate;
        calculateItemTotal(index);
    });

    // Remove button
    document.querySelector(`.remove-item[data-index="${index}"]`)?.addEventListener('click', function() {
        document.getElementById(`item-row-${index}`).remove();
        calculateGrandTotal();
    });

    // Add item below button
    document.querySelector(`.add-item-below[data-index="${index}"]`)?.addEventListener('click', function() {
        addItem();
    });

    // Clear tax button
    document.querySelector(`.clear-tax[data-index="${index}"]`)?.addEventListener('click', function() {
        const taxSelect = document.querySelector(`.item-tax[data-index="${index}"]`);
        const taxRateInput = this.closest('tr').querySelector('.item-tax-rate');
        taxSelect.value = '';
        taxRateInput.value = '0';
        calculateItemTotal(index);
    });
}

function calculateItemTotal(index) {
    const quantity = parseFloat(document.querySelector(`.item-quantity[data-index="${index}"]`)?.value || 0);
    const price = parseFloat(document.querySelector(`.item-price[data-index="${index}"]`)?.value || 0);
    const discountRate = parseFloat(document.querySelector(`.item-discount[data-index="${index}"]`)?.value || 0);
    const taxSelect = document.querySelector(`.item-tax[data-index="${index}"]`);
    const taxRate = parseFloat(taxSelect?.options[taxSelect.selectedIndex]?.dataset.rate || 0);

    const amount = quantity * price;
    const discount = amount * (discountRate / 100);
    const taxAmount = (amount - discount) * (taxRate / 100);
    const total = amount - discount + taxAmount;

    const totalInput = document.querySelector(`#item-row-${index} .item-total`);
    if (totalInput) {
        totalInput.value = total.toFixed(2);
    }

    calculateGrandTotal();
}

function calculateGrandTotal() {
    let subtotal = 0;
    let totalDiscount = 0;
    let totalTax = 0;

    document.querySelectorAll('.item-quantity').forEach((input, idx) => {
        const index = input.dataset.index;
        const quantity = parseFloat(input.value || 0);
        const price = parseFloat(document.querySelector(`.item-price[data-index="${index}"]`)?.value || 0);
        const discountRate = parseFloat(document.querySelector(`.item-discount[data-index="${index}"]`)?.value || 0);
        const taxSelect = document.querySelector(`.item-tax[data-index="${index}"]`);
        const taxRate = parseFloat(taxSelect?.options[taxSelect.selectedIndex]?.dataset.rate || 0);

        const amount = quantity * price;
        const discount = amount * (discountRate / 100);
        const tax = (amount - discount) * (taxRate / 100);

        subtotal += amount;
        totalDiscount += discount;
        totalTax += tax;
    });

    const grandTotal = subtotal - totalDiscount + totalTax;

    document.getElementById('subtotalDisplay').textContent = subtotal.toFixed(2) + ' €';
    document.getElementById('discountDisplay').textContent = totalDiscount.toFixed(2) + ' €';
    document.getElementById('taxDisplay').textContent = totalTax.toFixed(2) + ' €';
    document.getElementById('totalDisplay').textContent = grandTotal.toFixed(2) + ' €';
}

// Vendor edit button visibility toggle
document.getElementById('contact_id').addEventListener('change', function() {
    const editBtn = document.getElementById('editVendorBtn');
    if (this.value) {
        editBtn.style.display = 'inline-block';
    } else {
        editBtn.style.display = 'none';
    }
});

// Add vendor button
document.getElementById('addVendorBtn').addEventListener('click', function() {
    window.open('{{ route("contacts.create", ["type" => "vendor"]) }}', '_blank', 'width=800,height=600');
});

// Edit vendor button
document.getElementById('editVendorBtn').addEventListener('click', function() {
    const vendorId = document.getElementById('contact_id').value;
    if (vendorId) {
        window.open(`/contacts/${vendorId}/edit`, '_blank', 'width=800,height=600');
    }
});

// Add category button
document.getElementById('addCategoryBtn').addEventListener('click', function() {
    const categoryName = prompt('Neue Kategorie Name:');
    if (categoryName) {
        // TODO: Implement category creation via AJAX
        alert('Kategorie-Erstellung wird implementiert');
    }
});

// Recurring type change handler
document.getElementById('recurring_type').addEventListener('change', function() {
    const customOptions = document.getElementById('customRecurringOptions');
    if (this.value === 'Benutzerdefiniert') {
        customOptions.style.display = 'block';
    } else {
        customOptions.style.display = 'none';
    }
});

// Set form enctype for file upload
document.getElementById('billForm').setAttribute('enctype', 'multipart/form-data');
</script>
@endsection

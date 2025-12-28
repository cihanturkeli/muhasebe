@extends('layouts.app')

@section('content')
<style>
.autocomplete-dropdown {
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    max-height: 250px;
    overflow-y: auto;
    background: white;
    border: 1px solid #dee2e6;
    border-radius: 0.25rem;
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
    z-index: 9999;
    margin-top: 0.125rem;
}

.autocomplete-item {
    padding: 0.5rem 0.75rem;
    cursor: pointer;
    border-bottom: 1px solid #f0f0f0;
}

.autocomplete-item:last-child {
    border-bottom: none;
}

.autocomplete-item:hover {
    background-color: #f8f9fa;
}

.autocomplete-item.no-results {
    cursor: default;
    color: #6c757d;
    font-style: italic;
}

.autocomplete-item.no-results:hover {
    background-color: white;
}

.autocomplete-item-name {
    font-weight: 600;
    color: #212529;
    margin-bottom: 0.25rem;
}

.autocomplete-item-details {
    font-size: 0.875rem;
    color: #6c757d;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.autocomplete-sku {
    font-family: monospace;
    background-color: #e9ecef;
    padding: 0.125rem 0.375rem;
    border-radius: 0.25rem;
    margin-right: 0.5rem;
}

.autocomplete-price {
    font-weight: 600;
    color: #198754;
}
</style>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h2>Fatura Düzenle #{{ $invoice->invoice_number }}</h2>
                <a href="{{ route('invoices.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Geri
                </a>
            </div>
        </div>
    </div>

    <form action="{{ route('invoices.update', $invoice) }}" method="POST" id="invoiceForm">
        @csrf
        @method('PUT')

        <!-- Single Wide Layout -->
        <div class="card mb-3">
            <div class="card-header">
                <h5 class="mb-0">Fatura Bilgileri</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <!-- Customer -->
                    <div class="col-md-4 mb-3">
                        <label for="contact_id" class="form-label">Müşteri <span class="text-danger">*</span></label>
                        <select class="form-select @error('contact_id') is-invalid @enderror"
                                id="contact_id" name="contact_id" required>
                            <option value="">- Müşteri Seçin -</option>
                            @foreach($customers as $customer)
                                <option value="{{ $customer->id }}" {{ old('contact_id', $invoice->contact_id) == $customer->id ? 'selected' : '' }}>
                                    {{ $customer->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('contact_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Currency -->
                    <div class="col-md-4 mb-3">
                        <label for="currency_id" class="form-label">Para Birimi <span class="text-danger">*</span></label>
                        <select class="form-select @error('currency_id') is-invalid @enderror"
                                id="currency_id" name="currency_id" required>
                            <option value="">- Para Birimi Seçin -</option>
                            @foreach($currencies as $currency)
                                <option value="{{ $currency->id }}"
                                    {{ old('currency_id', $invoice->currency_id) == $currency->id ? 'selected' : '' }}>
                                    {{ $currency->code }} - {{ $currency->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('currency_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Category -->
                    <div class="col-md-4 mb-3">
                        <label for="category_id" class="form-label">Kategori</label>
                        <select class="form-select @error('category_id') is-invalid @enderror"
                                id="category_id" name="category_id">
                            <option value="">- Kategori Seçin -</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $invoice->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <!-- Invoice Number -->
                    <div class="col-md-4 mb-3">
                        <label for="invoice_number" class="form-label">Fatura No <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('invoice_number') is-invalid @enderror"
                               id="invoice_number" name="invoice_number"
                               value="{{ old('invoice_number', $invoice->invoice_number) }}" required>
                        @error('invoice_number')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Invoice Date -->
                    <div class="col-md-4 mb-3">
                        <label for="invoiced_at" class="form-label">Fatura Tarihi <span class="text-danger">*</span></label>
                        <input type="date" class="form-control @error('invoiced_at') is-invalid @enderror"
                               id="invoiced_at" name="invoiced_at"
                               value="{{ old('invoiced_at', $invoice->invoiced_at) }}" required>
                        @error('invoiced_at')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Due Date -->
                    <div class="col-md-4 mb-3">
                        <label for="due_at" class="form-label">Vade Tarihi <span class="text-danger">*</span></label>
                        <input type="date" class="form-control @error('due_at') is-invalid @enderror"
                               id="due_at" name="due_at"
                               value="{{ old('due_at', $invoice->due_at) }}" required>
                        @error('due_at')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <!-- Status -->
                    <div class="col-md-4 mb-3">
                        <label for="status" class="form-label">Durum <span class="text-danger">*</span></label>
                        <select class="form-select @error('status') is-invalid @enderror"
                                id="status" name="status" required>
                            <option value="draft" {{ old('status', $invoice->status) == 'draft' ? 'selected' : '' }}>Taslak</option>
                            <option value="sent" {{ old('status', $invoice->status) == 'sent' ? 'selected' : '' }}>Gönderildi</option>
                            <option value="viewed" {{ old('status', $invoice->status) == 'viewed' ? 'selected' : '' }}>Görüntülendi</option>
                            <option value="partial" {{ old('status', $invoice->status) == 'partial' ? 'selected' : '' }}>Kısmi Ödendi</option>
                            <option value="paid" {{ old('status', $invoice->status) == 'paid' ? 'selected' : '' }}>Ödendi</option>
                            <option value="cancelled" {{ old('status', $invoice->status) == 'cancelled' ? 'selected' : '' }}>İptal</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Enabled -->
                    <div class="col-md-4 mb-3">
                        <label class="form-label d-block">Aktiviert</label>
                        <div class="btn-group" role="group">
                            <input type="radio" class="btn-check" name="enabled" id="enabled_yes" value="1" {{ old('enabled', $invoice->enabled) == 1 ? 'checked' : '' }}>
                            <label class="btn btn-outline-success" for="enabled_yes">Ja</label>

                            <input type="radio" class="btn-check" name="enabled" id="enabled_no" value="0" {{ old('enabled', $invoice->enabled) == 0 ? 'checked' : '' }}>
                            <label class="btn btn-outline-secondary" for="enabled_no">Nein</label>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Invoice Items -->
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
                            <textarea class="form-control" id="notes" name="notes" rows="3">{{ old('notes', $invoice->notes) }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label for="footer" class="form-label">Alt Bilgi</label>
                            <textarea class="form-control" id="footer" name="footer" rows="2">{{ old('footer', $invoice->footer) }}</textarea>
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
            <a href="{{ route('invoices.show', $invoice) }}" class="btn btn-secondary">
                İptal
            </a>
        </div>
    </form>
</div>

<script>
// Items data from backend
const items = @json($items);
const taxes = @json($taxes);
const existingInvoiceItems = @json($invoice->items);

let itemCounter = 0;

// Add existing items on load
document.addEventListener('DOMContentLoaded', function() {
    if (existingInvoiceItems && existingInvoiceItems.length > 0) {
        existingInvoiceItems.forEach(invoiceItem => {
            addItem(invoiceItem);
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

    const itemName = existingItem ? existingItem.name : '';
    const itemDesc = existingItem ? existingItem.description || '' : '';
    const itemQty = existingItem ? existingItem.quantity : 1;
    const itemPrice = existingItem ? existingItem.price : 0;
    const itemTaxId = existingItem ? existingItem.tax_id || '' : '';
    const itemTaxRate = existingItem ? existingItem.tax_rate : 0;
    const itemDiscountRate = existingItem ? existingItem.discount_rate : 0;
    const itemId = existingItem ? existingItem.item_id || '' : '';

    row.innerHTML = `
        <td class="text-center">
            <button type="button" class="btn btn-sm btn-danger remove-item d-block mb-1" data-index="${itemCounter}" title="Zeile löschen">
                <i class="bi bi-trash"></i>
            </button>
            <button type="button" class="btn btn-sm btn-primary add-item-below" data-index="${itemCounter}" title="Zeile hinzufügen">
                <i class="bi bi-plus"></i>
            </button>
        </td>
        <td style="position: relative;">
            <input type="text"
                   class="form-control form-control-sm item-search"
                   placeholder="Ürün ara (min 3 karakter)"
                   data-index="${itemCounter}"
                   autocomplete="off"
                   value="${itemName}">
            <div class="autocomplete-dropdown" id="autocomplete-${itemCounter}" style="display: none;"></div>
            <input type="hidden" name="items[${itemCounter}][item_id]" class="item-id-hidden" data-index="${itemCounter}" value="${itemId}">
            <input type="text" class="form-control form-control-sm mt-1" name="items[${itemCounter}][name]" placeholder="Ürün/Hizmet Adı" value="${itemName}" required>
        </td>
        <td>
            <textarea class="form-control form-control-sm" name="items[${itemCounter}][description]" rows="2">${itemDesc}</textarea>
        </td>
        <td>
            <input type="number" step="0.01" class="form-control form-control-sm item-quantity" name="items[${itemCounter}][quantity]" value="${itemQty}" min="0" required data-index="${itemCounter}">
        </td>
        <td>
            <input type="number" step="0.01" class="form-control form-control-sm item-price" name="items[${itemCounter}][price]" value="${itemPrice}" min="0" required data-index="${itemCounter}">
        </td>
        <td>
            <div class="input-group input-group-sm">
                <select class="form-select form-select-sm item-tax" name="items[${itemCounter}][tax_id]" data-index="${itemCounter}">
                    <option value="" data-rate="0">Wählen...</option>
                    ${taxes.map(tax => `<option value="${tax.id}" data-rate="${tax.rate}" ${itemTaxId == tax.id ? 'selected' : ''}>${tax.rate}%</option>`).join('')}
                </select>
                <button type="button" class="btn btn-outline-secondary clear-tax" data-index="${itemCounter}" title="Steuer löschen">
                    <i class="bi bi-x"></i>
                </button>
            </div>
            <input type="hidden" name="items[${itemCounter}][tax_rate]" class="item-tax-rate" value="${itemTaxRate}">
        </td>
        <td>
            <input type="number" step="0.01" class="form-control form-control-sm item-discount" name="items[${itemCounter}][discount_rate]" value="${itemDiscountRate}" min="0" max="100" data-index="${itemCounter}">
        </td>
        <td>
            <input type="text" class="form-control form-control-sm item-total" readonly value="0.00">
        </td>
    `;

    tbody.appendChild(row);

    // Add event listeners
    attachItemListeners(itemCounter);

    // Calculate initial total for this item
    calculateItemTotal(itemCounter);

    itemCounter++;
}

function attachItemListeners(index) {
    // Item search autocomplete
    const searchInput = document.querySelector(`.item-search[data-index="${index}"]`);
    const autocompleteDropdown = document.getElementById(`autocomplete-${index}`);
    const nameInput = document.querySelector(`input[name="items[${index}][name]"]`);
    const itemIdInput = document.querySelector(`.item-id-hidden[data-index="${index}"]`);
    const priceInput = document.querySelector(`.item-price[data-index="${index}"]`);
    const taxSelect = document.querySelector(`.item-tax[data-index="${index}"]`);

    let searchTimeout;

    searchInput?.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        const query = this.value.trim();

        if (query.length < 3) {
            autocompleteDropdown.style.display = 'none';
            return;
        }

        searchTimeout = setTimeout(() => {
            // Filter items based on search query
            const filteredItems = items.filter(item => {
                const searchText = query.toLowerCase();
                return item.name.toLowerCase().includes(searchText) ||
                       (item.sku && item.sku.toLowerCase().includes(searchText));
            });

            if (filteredItems.length === 0) {
                autocompleteDropdown.innerHTML = '<div class="autocomplete-item no-results">Sonuç bulunamadı</div>';
                autocompleteDropdown.style.display = 'block';
                return;
            }

            // Display results
            autocompleteDropdown.innerHTML = filteredItems.map(item => {
                const price = parseFloat(item.sale_price || 0);
                return `
                    <div class="autocomplete-item" data-item-id="${item.id}" data-item-index="${index}">
                        <div class="autocomplete-item-name">${item.name}</div>
                        <div class="autocomplete-item-details">
                            ${item.sku ? `<span class="autocomplete-sku">SKU: ${item.sku}</span>` : ''}
                            <span class="autocomplete-price">${price.toFixed(2)} €</span>
                        </div>
                    </div>
                `;
            }).join('');
            autocompleteDropdown.style.display = 'block';

            // Add click listeners to autocomplete items
            autocompleteDropdown.querySelectorAll('.autocomplete-item:not(.no-results)').forEach(item => {
                item.addEventListener('click', function() {
                    const itemId = this.dataset.itemId;
                    const selectedItem = items.find(i => i.id == itemId);

                    if (selectedItem) {
                        // Fill in the fields
                        searchInput.value = selectedItem.name;
                        nameInput.value = selectedItem.name;
                        itemIdInput.value = selectedItem.id;
                        priceInput.value = parseFloat(selectedItem.sale_price || 0).toFixed(2);

                        // Set tax if available
                        if (selectedItem.tax && selectedItem.tax.rate) {
                            const taxRate = parseFloat(selectedItem.tax.rate);
                            for (let opt of taxSelect.options) {
                                if (parseFloat(opt.dataset.rate) === taxRate) {
                                    taxSelect.value = opt.value;
                                    taxSelect.dispatchEvent(new Event('change'));
                                    break;
                                }
                            }
                        }

                        calculateItemTotal(index);
                    }

                    autocompleteDropdown.style.display = 'none';
                });
            });
        }, 300);
    });

    // Hide dropdown when clicking outside
    document.addEventListener('click', function(e) {
        if (!searchInput?.contains(e.target) && !autocompleteDropdown?.contains(e.target)) {
            autocompleteDropdown.style.display = 'none';
        }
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
        if (document.querySelectorAll('#itemsBody tr').length > 1) {
            document.getElementById(`item-row-${index}`).remove();
            calculateGrandTotal();
        } else {
            alert('En az bir kalem bulunmalıdır.');
        }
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
</script>
@endsection

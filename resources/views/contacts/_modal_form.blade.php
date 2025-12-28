<!-- Contact Quick Add Modal -->
<div class="modal fade" id="contactQuickAddModal" tabindex="-1" aria-labelledby="contactQuickAddModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="contactQuickAddModalLabel">Neu Kunde</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="contactQuickAddForm">
                @csrf
                <div class="modal-body">
                    <ul class="nav nav-tabs mb-3" id="contactTypeTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="customer-tab" data-bs-toggle="tab" data-bs-target="#customer-panel"
                                    type="button" role="tab" aria-controls="customer-panel" aria-selected="true">
                                Rechnung an
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="vendor-tab" data-bs-toggle="tab" data-bs-target="#vendor-panel"
                                    type="button" role="tab" aria-controls="vendor-panel" aria-selected="false">
                                Liefern an
                            </button>
                        </li>
                    </ul>

                    <div class="tab-content" id="contactTypeTabContent">
                        <div class="tab-pane fade show active" id="customer-panel" role="tabpanel" aria-labelledby="customer-tab">
                            <input type="hidden" name="type" id="contact_type" value="customer">

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="contact_name" class="form-label">Name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="contact_name" name="name" required>
                                        <div class="invalid-feedback" id="name_error"></div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="contact_email" class="form-label">E-Mail</label>
                                        <input type="email" class="form-control" id="contact_email" name="email">
                                        <div class="invalid-feedback" id="email_error"></div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="contact_tax_number" class="form-label">USt-IdNr.</label>
                                        <input type="text" class="form-control" id="contact_tax_number" name="tax_number">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="contact_phone" class="form-label">Telefon</label>
                                        <input type="text" class="form-control" id="contact_phone" name="phone">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="contact_currency" class="form-label">Währung <span class="text-danger">*</span></label>
                                        <select class="form-select" id="contact_currency" name="currency_id" required>
                                            <option value="">- Währung wählen -</option>
                                            @foreach($currencies ?? [] as $currency)
                                                <option value="{{ $currency->id }}">{{ $currency->code }} - {{ $currency->name }}</option>
                                            @endforeach
                                        </select>
                                        <div class="invalid-feedback" id="currency_id_error"></div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="contact_website" class="form-label">Webseite</label>
                                        <input type="url" class="form-control" id="contact_website" name="website">
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="contact_address" class="form-label">Adresse</label>
                                <textarea class="form-control" id="contact_address" name="address" rows="3"></textarea>
                            </div>

                            <div class="mb-3">
                                <label for="contact_customer_group" class="form-label">Kundengruppe <span class="text-danger">*</span></label>
                                <select class="form-select" id="contact_customer_group" name="customer_group_id" required>
                                    <option value="">- Gruppe wählen -</option>
                                    @foreach($customerGroups ?? [] as $group)
                                        <option value="{{ $group->id }}">{{ $group->name }}</option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback" id="customer_group_id_error"></div>
                            </div>
                        </div>
                    </div>

                    <div class="alert alert-danger d-none" id="modalErrorAlert"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Abbrechen</button>
                    <button type="submit" class="btn btn-success" id="saveContactBtn">
                        <i class="bi bi-save"></i> Speichern
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Handle tab switching to change contact type
document.querySelectorAll('#contactTypeTabs button[data-bs-toggle="tab"]').forEach(tab => {
    tab.addEventListener('shown.bs.tab', function (event) {
        const targetId = event.target.getAttribute('data-bs-target');
        if (targetId === '#customer-panel') {
            document.getElementById('contact_type').value = 'customer';
            document.getElementById('contactQuickAddModalLabel').textContent = 'Neu Kunde';
        } else {
            document.getElementById('contact_type').value = 'vendor';
            document.getElementById('contactQuickAddModalLabel').textContent = 'Neu Lieferant';
        }
    });
});

// Handle contact quick add form submission
document.getElementById('contactQuickAddForm').addEventListener('submit', function(e) {
    e.preventDefault();

    const form = this;
    const formData = new FormData(form);
    const saveBtn = document.getElementById('saveContactBtn');
    const originalBtnText = saveBtn.innerHTML;

    // Disable submit button and show loading
    saveBtn.disabled = true;
    saveBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Wird gespeichert...';

    // Clear previous errors
    document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
    document.querySelectorAll('.invalid-feedback').forEach(el => el.textContent = '');
    document.getElementById('modalErrorAlert').classList.add('d-none');

    // Send AJAX request
    fetch('{{ route("contacts.store") }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json',
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Close modal
            const modal = bootstrap.Modal.getInstance(document.getElementById('contactQuickAddModal'));
            modal.hide();

            // Reset form
            form.reset();

            // Trigger custom event with the new contact data
            const event = new CustomEvent('contactAdded', {
                detail: {
                    contact: data.contact
                }
            });
            window.dispatchEvent(event);

            // Show success message (optional)
            // You can add a toast notification here if needed
        } else {
            // Handle validation errors
            if (data.errors) {
                Object.keys(data.errors).forEach(key => {
                    const input = form.querySelector(`[name="${key}"]`);
                    const errorDiv = document.getElementById(`${key}_error`);
                    if (input) {
                        input.classList.add('is-invalid');
                    }
                    if (errorDiv) {
                        errorDiv.textContent = data.errors[key][0];
                    }
                });
            }

            // Show general error message
            const errorAlert = document.getElementById('modalErrorAlert');
            errorAlert.textContent = data.message || 'Ein Fehler ist aufgetreten. Bitte versuchen Sie es erneut.';
            errorAlert.classList.remove('d-none');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        const errorAlert = document.getElementById('modalErrorAlert');
        errorAlert.textContent = 'Ein Fehler ist aufgetreten. Bitte versuchen Sie es erneut.';
        errorAlert.classList.remove('d-none');
    })
    .finally(() => {
        // Re-enable submit button
        saveBtn.disabled = false;
        saveBtn.innerHTML = originalBtnText;
    });
});

// Reset form when modal is closed
document.getElementById('contactQuickAddModal').addEventListener('hidden.bs.modal', function () {
    const form = document.getElementById('contactQuickAddForm');
    form.reset();
    document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
    document.querySelectorAll('.invalid-feedback').forEach(el => el.textContent = '');
    document.getElementById('modalErrorAlert').classList.add('d-none');

    // Reset to customer tab
    const customerTab = document.getElementById('customer-tab');
    const customerTabInstance = new bootstrap.Tab(customerTab);
    customerTabInstance.show();
});
</script>

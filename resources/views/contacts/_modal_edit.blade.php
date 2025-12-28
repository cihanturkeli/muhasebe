<!-- Contact Quick Edit Modal -->
<div class="modal fade" id="contactQuickEditModal" tabindex="-1" aria-labelledby="contactQuickEditModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="contactQuickEditModalLabel">Kontakt Bearbeiten</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="contactQuickEditForm">
                @csrf
                @method('PUT')
                <input type="hidden" id="edit_contact_id" name="contact_id">
                <input type="hidden" id="edit_contact_type" name="type">

                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_contact_name" class="form-label">Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="edit_contact_name" name="name" required>
                                <div class="invalid-feedback" id="edit_name_error"></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_contact_email" class="form-label">E-Mail</label>
                                <input type="email" class="form-control" id="edit_contact_email" name="email">
                                <div class="invalid-feedback" id="edit_email_error"></div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_contact_tax_number" class="form-label">USt-IdNr.</label>
                                <input type="text" class="form-control" id="edit_contact_tax_number" name="tax_number">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_contact_phone" class="form-label">Telefon</label>
                                <input type="text" class="form-control" id="edit_contact_phone" name="phone">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_contact_currency" class="form-label">Währung</label>
                                <select class="form-select" id="edit_contact_currency" name="currency_id">
                                    <option value="">- Währung wählen -</option>
                                    @foreach($currencies ?? [] as $currency)
                                        <option value="{{ $currency->id }}">{{ $currency->code }} - {{ $currency->name }}</option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback" id="edit_currency_id_error"></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_contact_website" class="form-label">Webseite</label>
                                <input type="url" class="form-control" id="edit_contact_website" name="website">
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="edit_contact_billing_address" class="form-label">Rechnungsadresse</label>
                        <textarea class="form-control" id="edit_contact_billing_address" name="billing_address" rows="2"></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_contact_billing_city" class="form-label">Stadt</label>
                                <input type="text" class="form-control" id="edit_contact_billing_city" name="billing_city">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_contact_billing_zip_code" class="form-label">PLZ</label>
                                <input type="text" class="form-control" id="edit_contact_billing_zip_code" name="billing_zip_code">
                            </div>
                        </div>
                    </div>

                    <div class="mb-3" id="edit_customer_group_container">
                        <label for="edit_contact_customer_group" class="form-label">Kundengruppe</label>
                        <select class="form-select" id="edit_contact_customer_group" name="customer_group_id">
                            <option value="">- Gruppe wählen -</option>
                            @foreach($customerGroups ?? [] as $group)
                                <option value="{{ $group->id }}">{{ $group->name }}</option>
                            @endforeach
                        </select>
                        <div class="invalid-feedback" id="edit_customer_group_id_error"></div>
                    </div>

                    <div class="alert alert-danger d-none" id="modalEditErrorAlert"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Abbrechen</button>
                    <button type="submit" class="btn btn-success" id="updateContactBtn">
                        <i class="bi bi-save"></i> Aktualisieren
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Handle contact quick edit form submission
document.getElementById('contactQuickEditForm').addEventListener('submit', function(e) {
    e.preventDefault();

    const form = this;
    const formData = new FormData(form);
    const contactId = document.getElementById('edit_contact_id').value;
    const updateBtn = document.getElementById('updateContactBtn');
    const originalBtnText = updateBtn.innerHTML;

    // Disable submit button and show loading
    updateBtn.disabled = true;
    updateBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Wird aktualisiert...';

    // Clear previous errors
    document.querySelectorAll('#contactQuickEditModal .is-invalid').forEach(el => el.classList.remove('is-invalid'));
    document.querySelectorAll('#contactQuickEditModal .invalid-feedback').forEach(el => el.textContent = '');
    document.getElementById('modalEditErrorAlert').classList.add('d-none');

    // Send AJAX request
    fetch(`/contacts/${contactId}`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Close modal
            const modal = bootstrap.Modal.getInstance(document.getElementById('contactQuickEditModal'));
            modal.hide();

            // Update the contact dropdown
            const contactSelect = document.getElementById('contact_id');
            const selectedOption = contactSelect.querySelector(`option[value="${contactId}"]`);
            if (selectedOption) {
                selectedOption.textContent = data.contact.name;
            }

            // Show success message (optional)
            console.log('Contact updated successfully:', data.contact);
        } else {
            // Handle validation errors
            if (data.errors) {
                Object.keys(data.errors).forEach(key => {
                    const input = form.querySelector(`[name="${key}"]`);
                    const errorDiv = document.getElementById(`edit_${key}_error`);
                    if (input) {
                        input.classList.add('is-invalid');
                    }
                    if (errorDiv) {
                        errorDiv.textContent = data.errors[key][0];
                    }
                });
            }

            // Show general error message
            const errorAlert = document.getElementById('modalEditErrorAlert');
            errorAlert.textContent = data.message || 'Ein Fehler ist aufgetreten. Bitte versuchen Sie es erneut.';
            errorAlert.classList.remove('d-none');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        const errorAlert = document.getElementById('modalEditErrorAlert');
        errorAlert.textContent = 'Ein Fehler ist aufgetreten. Bitte versuchen Sie es erneut.';
        errorAlert.classList.remove('d-none');
    })
    .finally(() => {
        // Re-enable submit button
        updateBtn.disabled = false;
        updateBtn.innerHTML = originalBtnText;
    });
});

// Reset form when modal is closed
document.getElementById('contactQuickEditModal').addEventListener('hidden.bs.modal', function () {
    const form = document.getElementById('contactQuickEditForm');
    form.reset();
    document.querySelectorAll('#contactQuickEditModal .is-invalid').forEach(el => el.classList.remove('is-invalid'));
    document.querySelectorAll('#contactQuickEditModal .invalid-feedback').forEach(el => el.textContent = '');
    document.getElementById('modalEditErrorAlert').classList.add('d-none');
});

// Function to load contact data into edit modal
function loadContactDataForEdit(contactId) {
    // Show loading state
    const modal = new bootstrap.Modal(document.getElementById('contactQuickEditModal'));
    modal.show();

    const updateBtn = document.getElementById('updateContactBtn');
    updateBtn.disabled = true;
    updateBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Lädt...';

    // Fetch contact data
    fetch(`/contacts/${contactId}/edit`, {
        headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.contact) {
            const contact = data.contact;

            // Populate form fields
            document.getElementById('edit_contact_id').value = contact.id;
            document.getElementById('edit_contact_type').value = contact.type;
            document.getElementById('edit_contact_name').value = contact.name || '';
            document.getElementById('edit_contact_email').value = contact.email || '';
            document.getElementById('edit_contact_tax_number').value = contact.tax_number || '';
            document.getElementById('edit_contact_phone').value = contact.phone || '';
            document.getElementById('edit_contact_website').value = contact.website || '';
            document.getElementById('edit_contact_billing_address').value = contact.billing_address || '';
            document.getElementById('edit_contact_billing_city').value = contact.billing_city || '';
            document.getElementById('edit_contact_billing_zip_code').value = contact.billing_zip_code || '';
            document.getElementById('edit_contact_currency').value = contact.currency_id || '';
            document.getElementById('edit_contact_customer_group').value = contact.customer_group_id || '';

            // Update modal title
            document.getElementById('contactQuickEditModalLabel').textContent =
                contact.type === 'customer' ? 'Kunde Bearbeiten' : 'Lieferant Bearbeiten';

            // Show/hide customer group field based on type
            const customerGroupContainer = document.getElementById('edit_customer_group_container');
            if (contact.type === 'customer') {
                customerGroupContainer.style.display = 'block';
            } else {
                customerGroupContainer.style.display = 'none';
            }
        }
    })
    .catch(error => {
        console.error('Error loading contact:', error);
        alert('Fehler beim Laden der Kontaktdaten');
        modal.hide();
    })
    .finally(() => {
        updateBtn.disabled = false;
        updateBtn.innerHTML = '<i class="bi bi-save"></i> Aktualisieren';
    });
}
</script>

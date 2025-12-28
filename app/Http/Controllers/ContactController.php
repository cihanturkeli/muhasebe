<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;
use App\Models\Currency;
use App\Models\CustomerGroup;

class ContactController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $company = auth()->user()->companies()->first();

        if (!$company) {
            return redirect()->route('dashboard')->with('error', 'No company assigned.');
        }

        $type = $request->get('type', 'all');

        $query = $company->contacts()->with('currency');

        if ($type === 'customer') {
            $query->customers();
        } elseif ($type === 'vendor') {
            $query->vendors();
        }

        $contacts = $query->orderBy('name')->get();

        return view('contacts.index', compact('contacts', 'company', 'type'));
    }

    public function create(Request $request)
    {
        $company = auth()->user()->companies()->first();

        if (!$company) {
            return redirect()->route('dashboard')->with('error', 'No company assigned.');
        }

        $type = $request->get('type', 'customer');
        $currencies = $company->currencies()->where('enabled', true)->get();
        $customerGroups = $company->customerGroups()->where('enabled', true)->get();
        $countries = \App\Models\Country::orderBy('name')->get();

        return view('contacts.create', compact('company', 'type', 'currencies', 'customerGroups', 'countries'));
    }

    public function store(Request $request)
    {
        $company = auth()->user()->companies()->first();

        $validated = $request->validate([
            'type' => 'required|in:customer,vendor',
            'customer_group_id' => 'nullable|exists:customer_groups,id',
            'name' => 'required|string|max:255',
            'email' => [
                'nullable',
                'email',
                'max:255',
                function ($attribute, $value, $fail) use ($company, $request) {
                    if ($value) {
                        $exists = $company->contacts()
                            ->where('email', $value)
                            ->where('type', $request->input('type'))
                            ->exists();

                        if ($exists) {
                            $typeName = $request->input('type') === 'customer' ? 'Müşteri' : 'Tedarikçi';
                            $fail("Bu e-posta adresi zaten başka bir {$typeName} tarafından kullanılıyor.");
                        }
                    }
                },
            ],
            'tax_number' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:255',
            'website' => 'nullable|url|max:255',
            'address' => 'nullable|string',
            'billing_address' => 'nullable|string',
            'billing_city' => 'nullable|string|max:255',
            'billing_zip_code' => 'nullable|string|max:20',
            'billing_state' => 'nullable|string|max:255',
            'billing_country' => 'nullable|string|max:255',
            'shipping_address' => 'nullable|string',
            'shipping_city' => 'nullable|string|max:255',
            'shipping_zip_code' => 'nullable|string|max:20',
            'shipping_state' => 'nullable|string|max:255',
            'shipping_country' => 'nullable|string|max:255',
            'currency_id' => 'nullable|exists:currencies,id',
            'reference' => 'nullable|string',
            'enabled' => 'boolean',
        ]);

        $validated['company_id'] = $company->id;
        $validated['enabled'] = $request->has('enabled') ? true : false;

        $contact = Contact::create($validated);

        // If request is AJAX, return JSON response
        if ($request->expectsJson() || $request->ajax()) {
            // Load customer group relationship
            $contact->load('customerGroup');

            return response()->json([
                'success' => true,
                'message' => ($validated['type'] === 'customer' ? 'Müşteri' : 'Tedarikçi') . ' başarıyla oluşturuldu.',
                'contact' => [
                    'id' => $contact->id,
                    'name' => $contact->name,
                    'type' => $contact->type,
                    'email' => $contact->email,
                    'customer_group' => $contact->customerGroup,
                ]
            ]);
        }

        return redirect()->route('contacts.index', ['type' => $validated['type']])
            ->with('success', ($validated['type'] === 'customer' ? 'Müşteri' : 'Tedarikçi') . ' başarıyla oluşturuldu.');
    }

    public function edit(Contact $contact)
    {
        $company = auth()->user()->companies()->first();

        if ($contact->company_id !== $company->id) {
            abort(403, 'Unauthorized');
        }

        $currencies = $company->currencies()->where('enabled', true)->get();
        $customerGroups = $company->customerGroups()->where('enabled', true)->get();
        $countries = \App\Models\Country::orderBy('name')->get();

        // If request is AJAX, return JSON response
        if (request()->expectsJson() || request()->ajax()) {
            return response()->json([
                'success' => true,
                'contact' => $contact,
                'currencies' => $currencies,
                'customerGroups' => $customerGroups,
                'countries' => $countries
            ]);
        }

        return view('contacts.edit', compact('contact', 'company', 'currencies', 'customerGroups', 'countries'));
    }

    public function update(Request $request, Contact $contact)
    {
        $company = auth()->user()->companies()->first();

        if ($contact->company_id !== $company->id) {
            abort(403, 'Unauthorized');
        }

        $validated = $request->validate([
            'type' => 'required|in:customer,vendor',
            'customer_group_id' => 'nullable|exists:customer_groups,id',
            'name' => 'required|string|max:255',
            'email' => [
                'nullable',
                'email',
                'max:255',
                function ($attribute, $value, $fail) use ($company, $request, $contact) {
                    if ($value) {
                        $exists = $company->contacts()
                            ->where('email', $value)
                            ->where('type', $request->input('type'))
                            ->where('id', '!=', $contact->id)
                            ->exists();

                        if ($exists) {
                            $typeName = $request->input('type') === 'customer' ? 'Müşteri' : 'Tedarikçi';
                            $fail("Bu e-posta adresi zaten başka bir {$typeName} tarafından kullanılıyor.");
                        }
                    }
                },
            ],
            'tax_number' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:255',
            'website' => 'nullable|url|max:255',
            'billing_address' => 'nullable|string',
            'billing_country_id' => 'nullable|exists:countries,id',
            'billing_state_id' => 'nullable|exists:states,id',
            'billing_city_id' => 'nullable|exists:cities,id',
            'billing_city' => 'nullable|string|max:255',
            'billing_zip_code' => 'nullable|string|max:20',
            'billing_state' => 'nullable|string|max:255',
            'billing_country' => 'nullable|string|max:255',
            'shipping_address' => 'nullable|string',
            'shipping_country_id' => 'nullable|exists:countries,id',
            'shipping_state_id' => 'nullable|exists:states,id',
            'shipping_city_id' => 'nullable|exists:cities,id',
            'shipping_city' => 'nullable|string|max:255',
            'shipping_zip_code' => 'nullable|string|max:20',
            'shipping_state' => 'nullable|string|max:255',
            'shipping_country' => 'nullable|string|max:255',
            'currency_id' => 'nullable|exists:currencies,id',
            'reference' => 'nullable|string',
            'enabled' => 'boolean',
        ]);

        $validated['enabled'] = $request->has('enabled') ? true : false;

        $contact->update($validated);

        // If request is AJAX, return JSON response
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => ($validated['type'] === 'customer' ? 'Müşteri' : 'Tedarikçi') . ' başarıyla güncellendi.',
                'contact' => [
                    'id' => $contact->id,
                    'name' => $contact->name,
                    'type' => $contact->type,
                    'email' => $contact->email,
                ]
            ]);
        }

        return redirect()->route('contacts.index', ['type' => $validated['type']])
            ->with('success', ($validated['type'] === 'customer' ? 'Müşteri' : 'Tedarikçi') . ' başarıyla güncellendi.');
    }

    public function destroy(Contact $contact)
    {
        $company = auth()->user()->companies()->first();

        if ($contact->company_id !== $company->id) {
            abort(403, 'Unauthorized');
        }

        $type = $contact->type;
        $contact->delete();

        return redirect()->route('contacts.index', ['type' => $type])
            ->with('success', ($type === 'customer' ? 'Müşteri' : 'Tedarikçi') . ' başarıyla silindi.');
    }

    public function duplicate(Contact $contact)
    {
        $company = auth()->user()->companies()->first();

        if ($contact->company_id !== $company->id) {
            abort(403, 'Unauthorized');
        }

        $newContact = $contact->replicate();
        $newContact->name = $contact->name . ' (Kopya)';
        $newContact->enabled = false;
        $newContact->save();

        return redirect()->route('contacts.edit', $newContact)
            ->with('success', ($contact->type === 'customer' ? 'Müşteri' : 'Tedarikçi') . ' başarıyla kopyalandı.');
    }

    public function toggleStatus(Contact $contact)
    {
        $company = auth()->user()->companies()->first();

        if ($contact->company_id !== $company->id) {
            abort(403, 'Unauthorized');
        }

        $contact->enabled = !$contact->enabled;
        $contact->save();

        $status = $contact->enabled ? 'aktif' : 'pasif';
        return redirect()->route('contacts.index', ['type' => $contact->type])
            ->with('success', ($contact->type === 'customer' ? 'Müşteri' : 'Tedarikçi') . ' başarıyla ' . $status . ' edildi.');
    }
}

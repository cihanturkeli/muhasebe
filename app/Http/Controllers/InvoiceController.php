<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Contact;
use App\Models\Currency;
use App\Models\Category;
use App\Models\Item;
use App\Models\Tax;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $company = auth()->user()->companies()->first();

        $status = $request->get('status', 'all');

        $query = $company->invoices()->with(['contact', 'currency', 'category']);

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        $invoices = $query->orderBy('invoiced_at', 'desc')->get();

        return view('invoices.index', compact('invoices', 'status', 'company'));
    }

    public function create()
    {
        $company = auth()->user()->companies()->first();

        // Get customers only with their customer groups
        $customers = $company->contacts()->where('type', 'customer')->where('enabled', true)->with('customerGroup')->get();
        $currencies = $company->currencies()->where('enabled', true)->get();
        $categories = $company->categories()->where('type', 'income')->where('enabled', true)->get();
        $customerGroups = $company->customerGroups()->where('enabled', true)->get();
        $items = $company->items()->where('enabled', true)->with(['category', 'tax'])->get();
        $taxes = $company->taxes()->where('enabled', true)->get();

        // Generate invoice number
        $lastInvoice = $company->invoices()->orderBy('id', 'desc')->first();
        $invoiceNumber = 'INV-' . date('Y') . '-' . str_pad(($lastInvoice ? $lastInvoice->id + 1 : 1), 5, '0', STR_PAD_LEFT);

        return view('invoices.create', compact('customers', 'currencies', 'categories', 'customerGroups', 'items', 'taxes', 'invoiceNumber'));
    }

    public function store(Request $request)
    {
        $company = auth()->user()->companies()->first();

        $validated = $request->validate([
            'contact_id' => 'required|exists:contacts,id',
            'currency_id' => 'required|exists:currencies,id',
            'category_id' => 'nullable|exists:categories,id',
            'invoice_number' => 'required|string|unique:invoices,invoice_number',
            'invoiced_at' => 'required|date',
            'due_at' => 'required|date|after_or_equal:invoiced_at',
            'status' => 'required|in:draft,sent,viewed,partial,paid,cancelled',
            'recurring_type' => 'nullable|string',
            'recurring_interval' => 'nullable|integer|min:1',
            'recurring_period' => 'nullable|string',
            'recurring_count' => 'nullable|integer|min:0',
            'attachment' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'notes' => 'nullable|string',
            'footer' => 'nullable|string',
            'enabled' => 'nullable|boolean',
            'items' => 'required|array|min:1',
            'items.*.item_id' => 'nullable|exists:items,id',
            'items.*.name' => 'required|string',
            'items.*.description' => 'nullable|string',
            'items.*.quantity' => 'required|numeric|min:0',
            'items.*.price' => 'required|numeric|min:0',
            'items.*.tax_id' => 'nullable|exists:taxes,id',
            'items.*.tax_rate' => 'required|numeric|min:0|max:100',
            'items.*.discount_rate' => 'nullable|numeric|min:0|max:100',
        ]);

        // Calculate totals
        $amount = 0;
        $taxAmount = 0;
        $discountAmount = 0;

        foreach ($request->items as $item) {
            $itemAmount = $item['quantity'] * $item['price'];
            $itemDiscount = $itemAmount * ($item['discount_rate'] ?? 0) / 100;
            $itemTax = ($itemAmount - $itemDiscount) * $item['tax_rate'] / 100;

            $amount += $itemAmount;
            $discountAmount += $itemDiscount;
            $taxAmount += $itemTax;
        }

        $total = $amount - $discountAmount + $taxAmount;

        // Handle file upload
        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('invoices/attachments', 'public');
        }

        // Create invoice
        $invoice = $company->invoices()->create([
            'contact_id' => $validated['contact_id'],
            'currency_id' => $validated['currency_id'],
            'category_id' => $validated['category_id'],
            'invoice_number' => $validated['invoice_number'],
            'invoiced_at' => $validated['invoiced_at'],
            'due_at' => $validated['due_at'],
            'status' => $validated['status'],
            'recurring_type' => $validated['recurring_type'] ?? null,
            'recurring_interval' => $validated['recurring_interval'] ?? null,
            'recurring_period' => $validated['recurring_period'] ?? null,
            'recurring_count' => $validated['recurring_count'] ?? null,
            'amount' => $amount,
            'tax_amount' => $taxAmount,
            'discount_amount' => $discountAmount,
            'total' => $total,
            'notes' => $validated['notes'],
            'footer' => $validated['footer'],
            'attachment' => $attachmentPath,
            'enabled' => $validated['enabled'] ?? true,
        ]);

        // Create invoice items
        foreach ($request->items as $itemData) {
            $itemAmount = $itemData['quantity'] * $itemData['price'];
            $itemDiscount = $itemAmount * ($itemData['discount_rate'] ?? 0) / 100;
            $itemTax = ($itemAmount - $itemDiscount) * $itemData['tax_rate'] / 100;
            $itemTotal = $itemAmount - $itemDiscount + $itemTax;

            $invoice->items()->create([
                'company_id' => $company->id,
                'item_id' => $itemData['item_id'] ?? null,
                'tax_id' => $itemData['tax_id'] ?? null,
                'name' => $itemData['name'],
                'description' => $itemData['description'] ?? null,
                'quantity' => $itemData['quantity'],
                'price' => $itemData['price'],
                'tax_rate' => $itemData['tax_rate'],
                'discount_rate' => $itemData['discount_rate'] ?? 0,
                'amount' => $itemAmount,
                'tax_amount' => $itemTax,
                'discount_amount' => $itemDiscount,
                'total' => $itemTotal,
            ]);
        }

        return redirect()->route('invoices.show', $invoice)->with('success', 'Fatura başarıyla oluşturuldu.');
    }

    public function show(Invoice $invoice)
    {
        $company = auth()->user()->companies()->first();

        if ($invoice->company_id !== $company->id) {
            abort(403);
        }

        $invoice->load(['contact', 'currency', 'category', 'items.tax']);

        return view('invoices.show', compact('invoice'));
    }

    public function edit(Invoice $invoice)
    {
        $company = auth()->user()->companies()->first();

        if ($invoice->company_id !== $company->id) {
            abort(403);
        }

        $customers = $company->contacts()->where('type', 'customer')->where('enabled', true)->get();
        $currencies = $company->currencies()->where('enabled', true)->get();
        $categories = $company->categories()->where('type', 'income')->where('enabled', true)->get();
        $items = $company->items()->where('enabled', true)->with(['category', 'tax'])->get();
        $taxes = $company->taxes()->where('enabled', true)->get();

        $invoice->load(['items']);

        return view('invoices.edit', compact('invoice', 'customers', 'currencies', 'categories', 'items', 'taxes'));
    }

    public function update(Request $request, Invoice $invoice)
    {
        $company = auth()->user()->companies()->first();

        if ($invoice->company_id !== $company->id) {
            abort(403);
        }

        $validated = $request->validate([
            'contact_id' => 'required|exists:contacts,id',
            'currency_id' => 'required|exists:currencies,id',
            'category_id' => 'nullable|exists:categories,id',
            'invoice_number' => 'required|string|unique:invoices,invoice_number,' . $invoice->id,
            'invoiced_at' => 'required|date',
            'due_at' => 'required|date|after_or_equal:invoiced_at',
            'status' => 'required|in:draft,sent,viewed,partial,paid,cancelled',
            'notes' => 'nullable|string',
            'footer' => 'nullable|string',
            'enabled' => 'required|boolean',
            'items' => 'required|array|min:1',
            'items.*.item_id' => 'nullable|exists:items,id',
            'items.*.name' => 'required|string',
            'items.*.description' => 'nullable|string',
            'items.*.quantity' => 'required|numeric|min:0',
            'items.*.price' => 'required|numeric|min:0',
            'items.*.tax_id' => 'nullable|exists:taxes,id',
            'items.*.tax_rate' => 'required|numeric|min:0|max:100',
            'items.*.discount_rate' => 'nullable|numeric|min:0|max:100',
        ]);

        // Calculate totals
        $amount = 0;
        $taxAmount = 0;
        $discountAmount = 0;

        foreach ($request->items as $item) {
            $itemAmount = $item['quantity'] * $item['price'];
            $itemDiscount = $itemAmount * ($item['discount_rate'] ?? 0) / 100;
            $itemTax = ($itemAmount - $itemDiscount) * $item['tax_rate'] / 100;

            $amount += $itemAmount;
            $discountAmount += $itemDiscount;
            $taxAmount += $itemTax;
        }

        $total = $amount - $discountAmount + $taxAmount;

        // Update invoice
        $invoice->update([
            'contact_id' => $validated['contact_id'],
            'currency_id' => $validated['currency_id'],
            'category_id' => $validated['category_id'],
            'invoice_number' => $validated['invoice_number'],
            'invoiced_at' => $validated['invoiced_at'],
            'due_at' => $validated['due_at'],
            'status' => $validated['status'],
            'amount' => $amount,
            'tax_amount' => $taxAmount,
            'discount_amount' => $discountAmount,
            'total' => $total,
            'notes' => $validated['notes'],
            'footer' => $validated['footer'],
            'enabled' => $validated['enabled'],
        ]);

        // Delete old items and create new ones
        $invoice->items()->delete();

        foreach ($request->items as $itemData) {
            $itemAmount = $itemData['quantity'] * $itemData['price'];
            $itemDiscount = $itemAmount * ($itemData['discount_rate'] ?? 0) / 100;
            $itemTax = ($itemAmount - $itemDiscount) * $itemData['tax_rate'] / 100;
            $itemTotal = $itemAmount - $itemDiscount + $itemTax;

            $invoice->items()->create([
                'company_id' => $company->id,
                'item_id' => $itemData['item_id'] ?? null,
                'tax_id' => $itemData['tax_id'] ?? null,
                'name' => $itemData['name'],
                'description' => $itemData['description'] ?? null,
                'quantity' => $itemData['quantity'],
                'price' => $itemData['price'],
                'tax_rate' => $itemData['tax_rate'],
                'discount_rate' => $itemData['discount_rate'] ?? 0,
                'amount' => $itemAmount,
                'tax_amount' => $itemTax,
                'discount_amount' => $itemDiscount,
                'total' => $itemTotal,
            ]);
        }

        return redirect()->route('invoices.show', $invoice)->with('success', 'Fatura başarıyla güncellendi.');
    }

    public function destroy(Invoice $invoice)
    {
        $company = auth()->user()->companies()->first();

        if ($invoice->company_id !== $company->id) {
            abort(403);
        }

        $invoice->delete();

        return redirect()->route('invoices.index')->with('success', 'Fatura başarıyla silindi.');
    }
}

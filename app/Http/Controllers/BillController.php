<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bill;
use App\Models\BillItem;
use App\Models\Contact;
use App\Models\Currency;
use App\Models\Category;
use App\Models\Item;
use App\Models\Tax;

class BillController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $user = auth()->user();
        $company = $user->companies()->first();

        if (!$company) {
            return redirect()->route('login')->with('error', 'No company assigned to this user.');
        }

        $query = $company->bills()->with(['contact', 'currency', 'category']);

        // Filter by status
        if ($request->has('status') && $request->status != 'all') {
            $query->where('status', $request->status);
        }

        $bills = $query->orderBy('billed_at', 'desc')->get();

        return view('bills.index', compact('company', 'bills'));
    }

    public function create()
    {
        $user = auth()->user();
        $company = $user->companies()->first();

        if (!$company) {
            return redirect()->route('login')->with('error', 'No company assigned to this user.');
        }

        // Get vendors only
        $vendors = $company->contacts()->where('type', 'vendor')->where('enabled', true)->get();
        $currencies = $company->currencies()->where('enabled', true)->get();
        $categories = $company->categories()->where('type', 'expense')->where('enabled', true)->get();
        $customerGroups = $company->customerGroups()->where('enabled', true)->get();
        $items = $company->items()->where('enabled', true)->get();
        $taxes = $company->taxes()->where('enabled', true)->get();

        return view('bills.create', compact('company', 'vendors', 'currencies', 'categories', 'customerGroups', 'items', 'taxes'));
    }

    public function store(Request $request)
    {
        $user = auth()->user();
        $company = $user->companies()->first();

        if (!$company) {
            return redirect()->route('login')->with('error', 'No company assigned to this user.');
        }

        $validated = $request->validate([
            'contact_id' => 'required|exists:contacts,id',
            'currency_id' => 'required|exists:currencies,id',
            'category_id' => 'nullable|exists:categories,id',
            'billed_at' => 'required|date',
            'due_at' => 'required|date',
            'notes' => 'nullable|string',
            'footer' => 'nullable|string',
            'recurring_type' => 'nullable|string',
            'recurring_interval' => 'nullable|integer|min:1',
            'recurring_period' => 'nullable|string',
            'recurring_count' => 'nullable|integer|min:0',
            'attachment' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'items' => 'required|array|min:1',
            'items.*.item_id' => 'nullable|exists:items,id',
            'items.*.name' => 'required|string',
            'items.*.description' => 'nullable|string',
            'items.*.quantity' => 'required|numeric|min:0.0001',
            'items.*.price' => 'required|numeric|min:0',
            'items.*.tax_id' => 'nullable|exists:taxes,id',
            'items.*.tax_rate' => 'required|numeric|min:0',
            'items.*.discount_rate' => 'nullable|numeric|min:0|max:100',
        ]);

        // Generate bill number
        $lastBill = $company->bills()->orderBy('id', 'desc')->first();
        $billNumber = 'BILL-' . date('Y') . '-' . str_pad(($lastBill ? $lastBill->id + 1 : 1), 5, '0', STR_PAD_LEFT);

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
            $attachmentPath = $request->file('attachment')->store('bills/attachments', 'public');
        }

        // Calculate next recurring date if applicable
        $recurringNextDate = null;
        if ($validated['recurring_type'] && $validated['recurring_type'] !== 'Nein' && $validated['recurring_type'] !== '') {
            if ($validated['recurring_type'] === 'Benutzerdefiniert' && $validated['recurring_interval'] && $validated['recurring_period']) {
                $recurringNextDate = $this->calculateNextRecurringDate($validated['billed_at'], $validated['recurring_interval'], $validated['recurring_period']);
            } else {
                $recurringNextDate = $this->calculateNextRecurringDate($validated['billed_at'], 1, $validated['recurring_type']);
            }
        }

        // Create bill
        $bill = Bill::create([
            'company_id' => $company->id,
            'contact_id' => $validated['contact_id'],
            'currency_id' => $validated['currency_id'],
            'category_id' => $validated['category_id'],
            'bill_number' => $billNumber,
            'billed_at' => $validated['billed_at'],
            'due_at' => $validated['due_at'],
            'amount' => $amount,
            'tax_amount' => $taxAmount,
            'discount_amount' => $discountAmount,
            'total' => $total,
            'notes' => $validated['notes'],
            'footer' => $validated['footer'],
            'recurring_type' => $validated['recurring_type'] ?? null,
            'recurring_interval' => $validated['recurring_interval'] ?? null,
            'recurring_period' => $validated['recurring_period'] ?? null,
            'recurring_count' => $validated['recurring_count'] ?? null,
            'recurring_next_date' => $recurringNextDate,
            'attachment' => $attachmentPath,
            'status' => 'draft',
        ]);

        // Create bill items
        foreach ($request->items as $item) {
            $itemAmount = $item['quantity'] * $item['price'];
            $itemDiscount = $itemAmount * ($item['discount_rate'] ?? 0) / 100;
            $itemTax = ($itemAmount - $itemDiscount) * $item['tax_rate'] / 100;
            $itemTotal = $itemAmount - $itemDiscount + $itemTax;

            BillItem::create([
                'company_id' => $company->id,
                'bill_id' => $bill->id,
                'item_id' => $item['item_id'] ?? null,
                'tax_id' => $item['tax_id'] ?? null,
                'name' => $item['name'],
                'description' => $item['description'] ?? null,
                'quantity' => $item['quantity'],
                'price' => $item['price'],
                'tax_rate' => $item['tax_rate'],
                'discount_rate' => $item['discount_rate'] ?? 0,
                'amount' => $itemAmount,
                'tax_amount' => $itemTax,
                'discount_amount' => $itemDiscount,
                'total' => $itemTotal,
            ]);
        }

        return redirect()->route('bills.show', $bill)->with('success', 'Gider faturası başarıyla oluşturuldu!');
    }

    public function show(Bill $bill)
    {
        $user = auth()->user();
        $company = $user->companies()->first();

        if (!$company || $bill->company_id !== $company->id) {
            abort(403, 'Unauthorized action.');
        }

        $bill->load(['contact', 'currency', 'category', 'items.tax']);

        return view('bills.show', compact('bill'));
    }

    public function edit(Bill $bill)
    {
        $user = auth()->user();
        $company = $user->companies()->first();

        if (!$company || $bill->company_id !== $company->id) {
            abort(403, 'Unauthorized action.');
        }

        $vendors = $company->contacts()->where('type', 'vendor')->where('enabled', true)->get();
        $currencies = $company->currencies()->where('enabled', true)->get();
        $categories = $company->categories()->where('type', 'expense')->where('enabled', true)->get();
        $items = $company->items()->where('enabled', true)->get();
        $taxes = $company->taxes()->where('enabled', true)->get();

        $bill->load(['items.item', 'items.tax']);

        return view('bills.edit', compact('company', 'bill', 'vendors', 'currencies', 'categories', 'items', 'taxes'));
    }

    public function update(Request $request, Bill $bill)
    {
        $user = auth()->user();
        $company = $user->companies()->first();

        if (!$company || $bill->company_id !== $company->id) {
            abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'contact_id' => 'required|exists:contacts,id',
            'currency_id' => 'required|exists:currencies,id',
            'category_id' => 'nullable|exists:categories,id',
            'billed_at' => 'required|date',
            'due_at' => 'required|date',
            'status' => 'required|in:draft,received,partial,paid,cancelled',
            'notes' => 'nullable|string',
            'footer' => 'nullable|string',
            'recurring_type' => 'nullable|string',
            'recurring_interval' => 'nullable|integer|min:1',
            'recurring_period' => 'nullable|string',
            'recurring_count' => 'nullable|integer|min:0',
            'attachment' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'items' => 'required|array|min:1',
            'items.*.item_id' => 'nullable|exists:items,id',
            'items.*.name' => 'required|string',
            'items.*.description' => 'nullable|string',
            'items.*.quantity' => 'required|numeric|min:0.0001',
            'items.*.price' => 'required|numeric|min:0',
            'items.*.tax_id' => 'nullable|exists:taxes,id',
            'items.*.tax_rate' => 'required|numeric|min:0',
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
        $attachmentPath = $bill->attachment;
        if ($request->hasFile('attachment')) {
            // Delete old attachment if exists
            if ($bill->attachment) {
                \Storage::disk('public')->delete($bill->attachment);
            }
            $attachmentPath = $request->file('attachment')->store('bills/attachments', 'public');
        }

        // Calculate next recurring date if applicable
        $recurringNextDate = $bill->recurring_next_date;
        if ($validated['recurring_type'] && $validated['recurring_type'] !== 'Nein' && $validated['recurring_type'] !== '') {
            if ($validated['recurring_type'] === 'Benutzerdefiniert' && $validated['recurring_interval'] && $validated['recurring_period']) {
                $recurringNextDate = $this->calculateNextRecurringDate($validated['billed_at'], $validated['recurring_interval'], $validated['recurring_period']);
            } else {
                $recurringNextDate = $this->calculateNextRecurringDate($validated['billed_at'], 1, $validated['recurring_type']);
            }
        }

        // Update bill
        $bill->update([
            'contact_id' => $validated['contact_id'],
            'currency_id' => $validated['currency_id'],
            'category_id' => $validated['category_id'],
            'billed_at' => $validated['billed_at'],
            'due_at' => $validated['due_at'],
            'status' => $validated['status'],
            'amount' => $amount,
            'tax_amount' => $taxAmount,
            'discount_amount' => $discountAmount,
            'total' => $total,
            'notes' => $validated['notes'],
            'footer' => $validated['footer'],
            'recurring_type' => $validated['recurring_type'] ?? null,
            'recurring_interval' => $validated['recurring_interval'] ?? null,
            'recurring_period' => $validated['recurring_period'] ?? null,
            'recurring_count' => $validated['recurring_count'] ?? null,
            'recurring_next_date' => $recurringNextDate,
            'attachment' => $attachmentPath,
        ]);

        // Delete old items
        $bill->items()->delete();

        // Create new items
        foreach ($request->items as $item) {
            $itemAmount = $item['quantity'] * $item['price'];
            $itemDiscount = $itemAmount * ($item['discount_rate'] ?? 0) / 100;
            $itemTax = ($itemAmount - $itemDiscount) * $item['tax_rate'] / 100;
            $itemTotal = $itemAmount - $itemDiscount + $itemTax;

            BillItem::create([
                'company_id' => $company->id,
                'bill_id' => $bill->id,
                'item_id' => $item['item_id'] ?? null,
                'tax_id' => $item['tax_id'] ?? null,
                'name' => $item['name'],
                'description' => $item['description'] ?? null,
                'quantity' => $item['quantity'],
                'price' => $item['price'],
                'tax_rate' => $item['tax_rate'],
                'discount_rate' => $item['discount_rate'] ?? 0,
                'amount' => $itemAmount,
                'tax_amount' => $itemTax,
                'discount_amount' => $itemDiscount,
                'total' => $itemTotal,
            ]);
        }

        return redirect()->route('bills.show', $bill)->with('success', 'Gider faturası başarıyla güncellendi!');
    }

    public function destroy(Bill $bill)
    {
        $user = auth()->user();
        $company = $user->companies()->first();

        if (!$company || $bill->company_id !== $company->id) {
            abort(403, 'Unauthorized action.');
        }

        $bill->delete();

        return redirect()->route('bills.index')->with('success', 'Gider faturası başarıyla silindi!');
    }

    /**
     * Calculate next recurring date based on interval and period
     */
    private function calculateNextRecurringDate($startDate, $interval, $period)
    {
        $date = new \DateTime($startDate);

        switch (strtolower($period)) {
            case 'täglich':
            case 'tag(e)':
                $date->modify("+{$interval} days");
                break;
            case 'wöchentlich':
            case 'woche(n)':
                $date->modify("+{$interval} weeks");
                break;
            case 'monatlich':
            case 'monat(e)':
                $date->modify("+{$interval} months");
                break;
            case 'jährlich':
            case 'jahr(e)':
                $date->modify("+{$interval} years");
                break;
        }

        return $date->format('Y-m-d');
    }
}

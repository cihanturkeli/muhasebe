<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;
use App\Models\Category;
use App\Models\Tax;

class ItemController extends Controller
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
        $search = $request->get('search');
        $categoryId = $request->get('category_id');
        $sortBy = $request->get('sort_by', 'name');
        $sortOrder = $request->get('sort_order', 'asc');

        $query = $company->items()->with(['category', 'tax']);

        // Filter by type
        if ($type === 'product') {
            $query->products();
        } elseif ($type === 'service') {
            $query->services();
        }

        // Search filter
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('sku', 'LIKE', "%{$search}%")
                  ->orWhere('description', 'LIKE', "%{$search}%");
            });
        }

        // Category filter
        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        // Sorting
        $allowedSortFields = ['name', 'sku', 'sale_price', 'ebay_price', 'amazon_price', 'quantity', 'enabled'];
        if (in_array($sortBy, $allowedSortFields)) {
            $query->orderBy($sortBy, $sortOrder);
        } else {
            $query->orderBy('name', 'asc');
        }

        $items = $query->get();

        // Get categories for filter dropdown
        $categories = $company->categories()->where('enabled', true)->where('type', 'item')->get();

        return view('items.index', compact('items', 'company', 'type', 'categories', 'search', 'categoryId', 'sortBy', 'sortOrder'));
    }

    public function create(Request $request)
    {
        $company = auth()->user()->companies()->first();

        if (!$company) {
            return redirect()->route('dashboard')->with('error', 'No company assigned.');
        }

        $type = $request->get('type', 'product');
        $categories = $company->categories()->where('enabled', true)->where('type', 'item')->get();
        $taxes = $company->taxes()->where('enabled', true)->get();

        return view('items.create', compact('company', 'type', 'categories', 'taxes'));
    }

    public function show(Item $item)
    {
        $company = auth()->user()->companies()->first();

        if ($item->company_id !== $company->id) {
            abort(403, 'Unauthorized');
        }

        return view('items.show', compact('item', 'company'));
    }

    public function store(Request $request)
    {
        $company = auth()->user()->companies()->first();

        $validated = $request->validate([
            'type' => 'required|in:product,service',
            'name' => 'required|string|max:255',
            'sku' => [
                'nullable',
                'string',
                'max:255',
                function ($attribute, $value, $fail) use ($company) {
                    if ($value && $company->items()->where('sku', $value)->exists()) {
                        $fail('Dieser Produktcode (SKU) wird bereits verwendet.');
                    }
                },
            ],
            'description' => 'nullable|string',
            'sale_price' => 'required|numeric|min:0',
            'ebay_price' => 'required|numeric|min:0',
            'amazon_price' => 'required|numeric|min:0',
            'purchase_price' => 'nullable|numeric|min:0',
            'quantity' => 'nullable|integer|min:0',
            'category_id' => 'nullable|exists:categories,id',
            'tax_id' => 'nullable|exists:taxes,id',
            'enabled' => 'required|in:0,1',
        ]);

        $validated['company_id'] = $company->id;
        $validated['enabled'] = (bool) $request->input('enabled', 1);

        Item::create($validated);

        return redirect()->route('items.index', ['type' => $validated['type']])
            ->with('success', ($validated['type'] === 'product' ? 'Ürün' : 'Hizmet') . ' başarıyla oluşturuldu.');
    }

    public function edit(Item $item)
    {
        $company = auth()->user()->companies()->first();

        if ($item->company_id !== $company->id) {
            abort(403, 'Unauthorized');
        }

        $categories = $company->categories()->where('enabled', true)->where('type', 'item')->get();
        $taxes = $company->taxes()->where('enabled', true)->get();

        return view('items.edit', compact('item', 'company', 'categories', 'taxes'));
    }

    public function update(Request $request, Item $item)
    {
        $company = auth()->user()->companies()->first();

        if ($item->company_id !== $company->id) {
            abort(403, 'Unauthorized');
        }

        $validated = $request->validate([
            'type' => 'required|in:product,service',
            'name' => 'required|string|max:255',
            'sku' => [
                'nullable',
                'string',
                'max:255',
                function ($attribute, $value, $fail) use ($company, $item) {
                    if ($value && $company->items()->where('sku', $value)->where('id', '!=', $item->id)->exists()) {
                        $fail('Dieser Produktcode (SKU) wird bereits verwendet.');
                    }
                },
            ],
            'description' => 'nullable|string',
            'sale_price' => 'required|numeric|min:0',
            'ebay_price' => 'required|numeric|min:0',
            'amazon_price' => 'required|numeric|min:0',
            'purchase_price' => 'nullable|numeric|min:0',
            'quantity' => 'nullable|integer|min:0',
            'category_id' => 'nullable|exists:categories,id',
            'tax_id' => 'nullable|exists:taxes,id',
            'enabled' => 'required|in:0,1',
        ]);

        $validated['enabled'] = (bool) $request->input('enabled', 0);

        $item->update($validated);

        return redirect()->route('items.index', ['type' => $validated['type']])
            ->with('success', ($validated['type'] === 'product' ? 'Ürün' : 'Hizmet') . ' başarıyla güncellendi.');
    }

    public function destroy(Item $item)
    {
        $company = auth()->user()->companies()->first();

        if ($item->company_id !== $company->id) {
            abort(403, 'Unauthorized');
        }

        $type = $item->type;
        $item->delete();

        return redirect()->route('items.index', ['type' => $type])
            ->with('success', ($type === 'product' ? 'Ürün' : 'Hizmet') . ' başarıyla silindi.');
    }

    public function duplicate(Item $item)
    {
        $company = auth()->user()->companies()->first();

        if ($item->company_id !== $company->id) {
            abort(403, 'Unauthorized');
        }

        $newItem = $item->replicate();
        $newItem->name = $item->name . ' (Kopya)';
        $newItem->sku = $item->sku;
        $newItem->enabled = false;
        $newItem->save();

        return redirect()->route('items.edit', $newItem)
            ->with('success', ($item->type === 'product' ? 'Ürün' : 'Hizmet') . ' başarıyla kopyalandı.');
    }

    public function toggleStatus(Item $item)
    {
        $company = auth()->user()->companies()->first();

        if ($item->company_id !== $company->id) {
            abort(403, 'Unauthorized');
        }

        $item->enabled = !$item->enabled;
        $item->save();

        $status = $item->enabled ? 'aktif' : 'pasif';
        return redirect()->route('items.index', ['type' => $item->type])
            ->with('success', ($item->type === 'product' ? 'Ürün' : 'Hizmet') . ' başarıyla ' . $status . ' edildi.');
    }
}

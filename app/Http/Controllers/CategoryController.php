<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $company = auth()->user()->companies()->first();

        if (!$company) {
            return redirect()->route('dashboard')->with('error', 'No company assigned.');
        }

        $categories = $company->categories()
            ->whereNull('parent_id')
            ->with('children')
            ->orderBy('type')
            ->orderBy('name')
            ->get();

        return view('categories.index', compact('categories', 'company'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $company = auth()->user()->companies()->first();

        if (!$company) {
            return redirect()->route('dashboard')->with('error', 'No company assigned.');
        }

        $parentCategories = $company->categories()
            ->whereNull('parent_id')
            ->orderBy('name')
            ->get();

        return view('categories.create', compact('company', 'parentCategories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $company = auth()->user()->companies()->first();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:income,expense,item,other',
            'color' => 'required|string|max:7',
            'parent_id' => 'nullable|exists:categories,id',
            'enabled' => 'boolean',
        ]);

        $validated['company_id'] = $company->id;
        $validated['enabled'] = $request->has('enabled') ? true : false;

        Category::create($validated);

        return redirect()->route('categories.index')
            ->with('success', 'Kategori başarıyla oluşturuldu.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        $this->authorize('view', $category);

        return view('categories.show', compact('category'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        $company = auth()->user()->companies()->first();

        // Check if category belongs to user's company
        if ($category->company_id !== $company->id) {
            abort(403, 'Unauthorized');
        }

        $parentCategories = $company->categories()
            ->whereNull('parent_id')
            ->where('id', '!=', $category->id)
            ->orderBy('name')
            ->get();

        return view('categories.edit', compact('category', 'company', 'parentCategories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
        $company = auth()->user()->companies()->first();

        // Check if category belongs to user's company
        if ($category->company_id !== $company->id) {
            abort(403, 'Unauthorized');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:income,expense,item,other',
            'color' => 'required|string|max:7',
            'parent_id' => 'nullable|exists:categories,id',
            'enabled' => 'boolean',
        ]);

        $validated['enabled'] = $request->has('enabled') ? true : false;

        $category->update($validated);

        return redirect()->route('categories.index')
            ->with('success', 'Kategori başarıyla güncellendi.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        $company = auth()->user()->companies()->first();

        // Check if category belongs to user's company
        if ($category->company_id !== $company->id) {
            abort(403, 'Unauthorized');
        }

        // Check if category has children
        if ($category->children()->count() > 0) {
            return redirect()->route('categories.index')
                ->with('error', 'Alt kategorileri olan kategori silinemez.');
        }

        $category->delete();

        return redirect()->route('categories.index')
            ->with('success', 'Kategori başarıyla silindi.');
    }
}

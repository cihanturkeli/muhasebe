<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tax;

class TaxController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $company = auth()->user()->companies()->first();

        if (!$company) {
            return redirect()->route('dashboard')->with('error', 'No company assigned.');
        }

        $taxes = $company->taxes()
            ->orderBy('name')
            ->get();

        return view('taxes.index', compact('taxes', 'company'));
    }

    public function create()
    {
        $company = auth()->user()->companies()->first();

        if (!$company) {
            return redirect()->route('dashboard')->with('error', 'No company assigned.');
        }

        return view('taxes.create', compact('company'));
    }

    public function store(Request $request)
    {
        $company = auth()->user()->companies()->first();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'rate' => 'required|numeric|min:0|max:100',
            'type' => 'required|in:normal,compound,fixed,inclusive,withholding',
            'enabled' => 'boolean',
        ]);

        $validated['company_id'] = $company->id;
        $validated['enabled'] = $request->has('enabled') ? true : false;

        Tax::create($validated);

        return redirect()->route('taxes.index')
            ->with('success', 'Vergi başarıyla oluşturuldu.');
    }

    public function edit(Tax $tax)
    {
        $company = auth()->user()->companies()->first();

        if ($tax->company_id !== $company->id) {
            abort(403, 'Unauthorized');
        }

        return view('taxes.edit', compact('tax', 'company'));
    }

    public function update(Request $request, Tax $tax)
    {
        $company = auth()->user()->companies()->first();

        if ($tax->company_id !== $company->id) {
            abort(403, 'Unauthorized');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'rate' => 'required|numeric|min:0|max:100',
            'type' => 'required|in:normal,compound,fixed,inclusive,withholding',
            'enabled' => 'boolean',
        ]);

        $validated['enabled'] = $request->has('enabled') ? true : false;

        $tax->update($validated);

        return redirect()->route('taxes.index')
            ->with('success', 'Vergi başarıyla güncellendi.');
    }

    public function destroy(Tax $tax)
    {
        $company = auth()->user()->companies()->first();

        if ($tax->company_id !== $company->id) {
            abort(403, 'Unauthorized');
        }

        $tax->delete();

        return redirect()->route('taxes.index')
            ->with('success', 'Vergi başarıyla silindi.');
    }
}

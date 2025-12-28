<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Currency;

class CurrencyController extends Controller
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

        $currencies = $company->currencies()
            ->orderBy('code')
            ->get();

        return view('currencies.index', compact('currencies', 'company'));
    }

    public function create()
    {
        $company = auth()->user()->companies()->first();

        if (!$company) {
            return redirect()->route('dashboard')->with('error', 'No company assigned.');
        }

        return view('currencies.create', compact('company'));
    }

    public function store(Request $request)
    {
        $company = auth()->user()->companies()->first();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:3',
            'rate' => 'required|numeric|min:0',
            'precision' => 'required|integer|min:0|max:4',
            'symbol' => 'required|string|max:10',
            'symbol_first' => 'boolean',
            'decimal_mark' => 'required|string|max:1',
            'thousands_separator' => 'required|string|max:1',
            'enabled' => 'boolean',
        ]);

        $validated['company_id'] = $company->id;
        $validated['code'] = strtoupper($validated['code']);
        $validated['symbol_first'] = $request->has('symbol_first') ? true : false;
        $validated['enabled'] = $request->has('enabled') ? true : false;

        Currency::create($validated);

        return redirect()->route('currencies.index')
            ->with('success', 'Para birimi başarıyla oluşturuldu.');
    }

    public function edit(Currency $currency)
    {
        $company = auth()->user()->companies()->first();

        if ($currency->company_id !== $company->id) {
            abort(403, 'Unauthorized');
        }

        return view('currencies.edit', compact('currency', 'company'));
    }

    public function update(Request $request, Currency $currency)
    {
        $company = auth()->user()->companies()->first();

        if ($currency->company_id !== $company->id) {
            abort(403, 'Unauthorized');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:3',
            'rate' => 'required|numeric|min:0',
            'precision' => 'required|integer|min:0|max:4',
            'symbol' => 'required|string|max:10',
            'symbol_first' => 'boolean',
            'decimal_mark' => 'required|string|max:1',
            'thousands_separator' => 'required|string|max:1',
            'enabled' => 'boolean',
        ]);

        $validated['code'] = strtoupper($validated['code']);
        $validated['symbol_first'] = $request->has('symbol_first') ? true : false;
        $validated['enabled'] = $request->has('enabled') ? true : false;

        $currency->update($validated);

        return redirect()->route('currencies.index')
            ->with('success', 'Para birimi başarıyla güncellendi.');
    }

    public function destroy(Currency $currency)
    {
        $company = auth()->user()->companies()->first();

        if ($currency->company_id !== $company->id) {
            abort(403, 'Unauthorized');
        }

        $currency->delete();

        return redirect()->route('currencies.index')
            ->with('success', 'Para birimi başarıyla silindi.');
    }
}

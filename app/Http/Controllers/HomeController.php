<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Company;
use App\Models\Currency;
use App\Models\Tax;
use App\Models\Category;
use App\Models\Contact;
use App\Models\Item;
use App\Models\Invoice;
use App\Models\Bill;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $user = auth()->user();

        // Get user's first company (for now, later we'll add company switcher)
        $company = $user->companies()->first();

        if (!$company) {
            return redirect()->route('login')->with('error', 'No company assigned to this user.');
        }

        // Get company statistics
        $stats = [
            'currencies' => $company->currencies()->count(),
            'taxes' => $company->taxes()->count(),
            'categories' => $company->categories()->count(),
            'contacts' => $company->contacts()->count(),
            'customers' => $company->contacts()->where('type', 'customer')->count(),
            'vendors' => $company->contacts()->where('type', 'vendor')->count(),
            'items' => $company->items()->count(),
            'products' => $company->items()->where('type', 'product')->count(),
            'services' => $company->items()->where('type', 'service')->count(),
            'invoices' => $company->invoices()->count(),
            'invoices_draft' => $company->invoices()->draft()->count(),
            'invoices_sent' => $company->invoices()->sent()->count(),
            'invoices_paid' => $company->invoices()->paid()->count(),
            'invoices_overdue' => $company->invoices()->overdue()->count(),
            'total_invoiced' => $company->invoices()->sum('total'),
            'total_paid' => $company->invoices()->paid()->sum('total'),
            'bills' => $company->bills()->count(),
            'bills_draft' => $company->bills()->draft()->count(),
            'bills_received' => $company->bills()->received()->count(),
            'bills_paid' => $company->bills()->paid()->count(),
            'bills_overdue' => $company->bills()->overdue()->count(),
            'total_bills' => $company->bills()->sum('total'),
            'total_bills_paid' => $company->bills()->paid()->sum('total'),
        ];

        // Get recent data
        $currencies = $company->currencies()->where('enabled', true)->get();
        $taxes = $company->taxes()->where('enabled', true)->get();
        $categories = $company->categories()->where('enabled', true)->whereNull('parent_id')->with('children')->get();
        $contacts = $company->contacts()->orderBy('created_at', 'desc')->get();
        $items = $company->items()->orderBy('created_at', 'desc')->with(['category', 'tax'])->get();
        $invoices = $company->invoices()->orderBy('invoiced_at', 'desc')->with(['contact', 'currency'])->get();
        $bills = $company->bills()->orderBy('billed_at', 'desc')->with(['contact', 'currency'])->get();

        return view('home', compact('company', 'stats', 'currencies', 'taxes', 'categories', 'contacts', 'items', 'invoices', 'bills'));
    }
}

<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return redirect('/login');
});

Auth::routes();

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\HomeController::class, 'index'])->name('dashboard');
    Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

    // Categories
    Route::resource('categories', App\Http\Controllers\CategoryController::class);

    // Currencies
    Route::resource('currencies', App\Http\Controllers\CurrencyController::class);

    // Taxes
    Route::resource('taxes', App\Http\Controllers\TaxController::class);

    // Contacts (Customers & Vendors)
    Route::resource('contacts', App\Http\Controllers\ContactController::class);
    Route::post('contacts/{contact}/duplicate', [App\Http\Controllers\ContactController::class, 'duplicate'])->name('contacts.duplicate');
    Route::post('contacts/{contact}/toggle-status', [App\Http\Controllers\ContactController::class, 'toggleStatus'])->name('contacts.toggleStatus');

    // Items (Products & Services)
    Route::resource('items', App\Http\Controllers\ItemController::class);
    Route::post('items/{item}/duplicate', [App\Http\Controllers\ItemController::class, 'duplicate'])->name('items.duplicate');
    Route::post('items/{item}/toggle-status', [App\Http\Controllers\ItemController::class, 'toggleStatus'])->name('items.toggleStatus');

    // Invoices
    Route::resource('invoices', App\Http\Controllers\InvoiceController::class);

    // Bills (Vendor Invoices)
    Route::resource('bills', App\Http\Controllers\BillController::class);

    // Settings
    Route::get('settings', [App\Http\Controllers\SettingsController::class, 'index'])->name('settings.index');
    Route::post('settings/update', [App\Http\Controllers\SettingsController::class, 'update'])->name('settings.update');

    // Location API
    Route::get('api/countries', [App\Http\Controllers\Api\LocationController::class, 'getCountries'])->name('api.countries');
    Route::get('api/states/{countryId}', [App\Http\Controllers\Api\LocationController::class, 'getStates'])->name('api.states');
    Route::get('api/cities/{stateId}', [App\Http\Controllers\Api\LocationController::class, 'getCities'])->name('api.cities');
    Route::get('api/lookup-zip/{zipCode}', [App\Http\Controllers\Api\LocationController::class, 'lookupByZipCode'])->name('api.lookup.zip');
});

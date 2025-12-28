<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Contact extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'company_id',
        'type',
        'customer_group_id',
        'name',
        'email',
        'tax_number',
        'phone',
        'website',
        'billing_address',
        'billing_city',
        'billing_zip_code',
        'billing_state',
        'billing_country',
        'billing_country_id',
        'billing_state_id',
        'billing_city_id',
        'shipping_address',
        'shipping_city',
        'shipping_zip_code',
        'shipping_state',
        'shipping_country',
        'shipping_country_id',
        'shipping_state_id',
        'shipping_city_id',
        'currency_id',
        'enabled',
        'reference',
    ];

    protected $casts = [
        'enabled' => 'boolean',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function currency()
    {
        return $this->belongsTo(Currency::class);
    }

    public function customerGroup()
    {
        return $this->belongsTo(CustomerGroup::class);
    }

    public function billingCountry()
    {
        return $this->belongsTo(Country::class, 'billing_country_id');
    }

    public function billingState()
    {
        return $this->belongsTo(State::class, 'billing_state_id');
    }

    public function billingCity()
    {
        return $this->belongsTo(City::class, 'billing_city_id');
    }

    public function shippingCountry()
    {
        return $this->belongsTo(Country::class, 'shipping_country_id');
    }

    public function shippingState()
    {
        return $this->belongsTo(State::class, 'shipping_state_id');
    }

    public function shippingCity()
    {
        return $this->belongsTo(City::class, 'shipping_city_id');
    }

    // Scope for customers
    public function scopeCustomers($query)
    {
        return $query->where('type', 'customer');
    }

    // Scope for vendors
    public function scopeVendors($query)
    {
        return $query->where('type', 'vendor');
    }

    // Get effective shipping address (falls back to billing if shipping is empty)
    public function getShippingAddressAttribute($value)
    {
        return $value ?: $this->billing_address;
    }

    public function getShippingCityAttribute($value)
    {
        return $value ?: $this->billing_city;
    }

    public function getShippingZipCodeAttribute($value)
    {
        return $value ?: $this->billing_zip_code;
    }

    public function getShippingStateAttribute($value)
    {
        return $value ?: $this->billing_state;
    }

    public function getShippingCountryAttribute($value)
    {
        return $value ?: $this->billing_country;
    }
}
